<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\City;
use App\Services\ImageStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    private const PER_PAGE = 8;

    private const SORTABLE = ['created_at', 'title', 'price'];

    public function __construct(private ImageStorage $images)
    {
    }

    /**
     * Public listing with search, filters and sorting.
     */
    public function index(Request $request, ?string $group = null)
    {
        $group = $group && array_key_exists($group, Category::GROUPS) ? $group : null;

        $announcement = $this->filtered($request, $group)
            ->where('is_validated', true)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('pages.announcement.index', [
            'announcement' => $announcement,
            'category' => Category::orderBy('cat')->orderBy('sub_cat')->get(),
            'city' => City::orderBy('name')->get(),
            'group' => $group,
            'title' => $group ? Category::GROUP_LABELS[$group] : 'Toutes les annonces',
        ]);
    }

    /**
     * Old POST endpoints are kept as GET aliases so links and bookmarks keep working.
     */
    public function filter_announcement(Request $request)
    {
        return redirect()->route('announcement', $request->only([
            'search', 'category', 'city', 'min_price', 'max_price', 'sort', 'order',
        ]));
    }

    public function search_announcement(Request $request)
    {
        return redirect()->route('announcement', $request->only('search'));
    }

    public function show(string $id)
    {
        $announcement = Announcement::with(['categoryRelation', 'cityRelation'])->findOrFail($id);

        if (!$announcement->is_validated && !$announcement->canBeManagedBy(auth()->user())) {
            abort(404);
        }

        $related = Announcement::with('cityRelation')
            ->where('is_validated', true)
            ->where('category', $announcement->category)
            ->whereKeyNot($announcement->id)
            ->latest()
            ->take(4)
            ->get();

        return view('pages.announcement.show', compact('announcement', 'related'));
    }

    public function my_announcement(Request $request)
    {
        $user = $request->user();

        $announcement = Announcement::with(['categoryRelation', 'cityRelation'])
            ->where(function (Builder $query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere(fn (Builder $q) => $q->whereNull('user_id')->where('username', $user->username));
            })
            ->latest()
            ->paginate(self::PER_PAGE);

        return view('pages.myannouncement', compact('announcement'));
    }

    public function create()
    {
        return view('pages.announcement.create', [
            'category' => Category::orderBy('cat')->orderBy('sub_cat')->get(),
            'city' => City::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $user = $request->user();

        $announcement = new Announcement($this->attributes($data));
        $announcement->user_id = $user->id;
        $announcement->username = $user->username;
        // Admin ads are published directly, member ads wait for validation.
        $announcement->is_validated = $user->isAdmin();
        $this->storePictures($request, $announcement);
        $announcement->save();

        $message = $user->isAdmin()
            ? 'Annonce publiée avec succès.'
            : 'Annonce envoyée. Elle sera visible après validation par un administrateur.';

        return redirect()->route('my_announcement')->with('success', $message);
    }

    public function edit(Request $request, string $id)
    {
        $announcement = $this->findManageable($request, $id);

        return view('pages.announcement.edit', [
            'announcement' => $announcement,
            'category' => Category::orderBy('cat')->orderBy('sub_cat')->get(),
            'city' => City::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $announcement = $this->findManageable($request, $id);
        $data = $request->validate($this->rules(false));

        $announcement->fill($this->attributes($data));
        $this->storePictures($request, $announcement);

        foreach ((array) $request->input('remove_pictures', []) as $field) {
            if (in_array($field, Announcement::PICTURES, true) && $field !== 'picture_1') {
                $announcement->{$field} = null;
            }
        }

        // A member's edited ad goes back to moderation.
        if (!$request->user()->isAdmin()) {
            $announcement->is_validated = false;
        }

        $announcement->save();

        return redirect()->route('my_announcement')->with('success', 'Annonce mise à jour avec succès.');
    }

    public function destroyPage()
    {
        $announcement = Announcement::with(['categoryRelation', 'cityRelation'])
            ->latest()
            ->paginate(self::PER_PAGE);

        return view('pages.announcement.delete', compact('announcement'));
    }

    public function destroy(Request $request, string $id)
    {
        $this->findManageable($request, $id)->delete();

        return redirect()->back()->with('success', 'Annonce supprimée avec succès.');
    }

    public function validateAnnouncementPage()
    {
        $announcement = Announcement::with(['categoryRelation', 'cityRelation'])
            ->where('is_validated', false)
            ->oldest()
            ->paginate(self::PER_PAGE);

        return view('pages.announcement.validate', compact('announcement'));
    }

    public function validateAnnouncement(string $id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return redirect()->back()->with('error', 'Annonce introuvable.');
        }

        $announcement->update(['is_validated' => true]);

        return redirect()->back()->with('success', 'Annonce validée avec succès.');
    }

    private function filtered(Request $request, ?string $group): Builder
    {
        $query = Announcement::query()->with(['categoryRelation', 'cityRelation']);

        if ($search = trim((string) $request->query('search'))) {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function (Builder $q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
            });
        }

        if ($group) {
            $query->whereHas('categoryRelation', fn (Builder $q) => $q->whereRaw('LOWER(cat) = ?', [Category::GROUPS[$group]]));
        }

        if ($category = $request->integer('category')) {
            $query->where('category', $category);
        }

        if ($city = $request->integer('city')) {
            $query->where('city', $city);
        }

        if (is_numeric($request->query('min_price'))) {
            $query->where('price', '>=', (float) $request->query('min_price'));
        }

        if (is_numeric($request->query('max_price'))) {
            $query->where('price', '<=', (float) $request->query('max_price'));
        }

        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : 'created_at';
        $order = $request->query('order') === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sort, $order)->orderBy('id', 'desc');
    }

    private function findManageable(Request $request, string $id): Announcement
    {
        $announcement = Announcement::findOrFail($id);

        abort_unless($announcement->canBeManagedBy($request->user()), 403, 'Action non autorisée.');

        return $announcement;
    }

    private function rules(bool $creating): array
    {
        $picture = 'image|mimes:jpeg,png,jpg,gif,webp|max:4096';

        return [
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|exists:category,id',
            'city' => 'required|exists:city,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'price' => 'required|numeric|min:0',
            'picture_1' => ($creating ? 'required|' : 'nullable|') . $picture,
            'picture_2' => 'nullable|' . $picture,
            'picture_3' => 'nullable|' . $picture,
            'picture_4' => 'nullable|' . $picture,
            'picture_5' => 'nullable|' . $picture,
        ];
    }

    private function attributes(array $data): array
    {
        return collect($data)->only(['email', 'phone', 'category', 'city', 'title', 'description', 'price'])->all();
    }

    private function storePictures(Request $request, Announcement $announcement): void
    {
        foreach (Announcement::PICTURES as $field) {
            if ($request->hasFile($field)) {
                $announcement->{$field} = $this->images->store($request->file($field));
            }
        }
    }
}
