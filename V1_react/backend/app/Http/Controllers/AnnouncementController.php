<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\User;
use App\Http\Requests\AnnouncementRequest;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Services\ImageStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @tags Annonces
 */
class AnnouncementController extends Controller
{
    private const PER_PAGE = 8;

    private const SORTABLE = ['created_at', 'title', 'price'];

    public function __construct(private ImageStorage $images)
    {
    }

    /**
     * List published ads
     *
     * Published ads, newest first, 8 per page. Combine the query parameters to search, filter and sort.
     *
     * @unauthenticated
     */
    public function index(Request $request)
    {
        return response()->json(
            $this->filtered($request)->where('is_validated', true)->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    /**
     * Show an ad
     *
     * One ad with its category, its city and up to 4 similar ads. A pending ad is only visible to its owner
     * and to admins (send the token); `can_manage` tells whether the caller may edit it.
     *
     * @unauthenticated
     */
    public function show(Request $request, string $id)
    {
        $announcement = Announcement::with(['categoryRelation', 'cityRelation'])->findOrFail($id);
        $user = $this->optionalUser($request);

        if (!$announcement->is_validated && !$announcement->canBeManagedBy($user)) {
            return response()->json(['message' => 'Annonce introuvable.'], 404);
        }

        $related = Announcement::with(['categoryRelation', 'cityRelation'])
            ->where('is_validated', true)
            ->where('category', $announcement->category)
            ->whereKeyNot($announcement->id)
            ->latest()
            ->take(4)
            ->get();

        return response()->json([
            'announcement' => $announcement,
            'related' => $related,
            'can_manage' => $announcement->canBeManagedBy($user),
        ]);
    }

    /**
     * List my ads
     *
     * The signed-in member's ads, published or pending, 8 per page.
     */
    public function mine(Request $request)
    {
        $user = $request->user();

        return response()->json(
            Announcement::with(['categoryRelation', 'cityRelation'])
                ->where(function (Builder $query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->orWhere(fn (Builder $q) => $q->whereNull('user_id')->where('username', $user->username));
                })
                ->latest()
                ->paginate(self::PER_PAGE)
        );
    }

    /**
     * Post an ad
     *
     * Send `multipart/form-data` with 1 to 5 photos. A member's ad waits for an admin to validate it;
     * an admin's ad is published at once.
     */
    public function store(StoreAnnouncementRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        $announcement = new Announcement($this->attributes($data));
        $announcement->user_id = $user->id;
        $announcement->username = $user->username;
        // Admin ads are published directly, member ads wait for validation.
        $announcement->is_validated = $user->isAdmin();
        $this->storePictures($request, $announcement);
        $announcement->save();

        return response()->json([
            'message' => $user->isAdmin()
                ? 'Annonce publiée avec succès.'
                : 'Annonce envoyée. Elle sera visible après validation par un administrateur.',
            'announcement' => $announcement->load(['categoryRelation', 'cityRelation']),
        ], 201);
    }

    /**
     * Edit an ad
     *
     * Only the owner or an admin. Uses `POST` so photos can be sent as `multipart/form-data`.
     * Photos you don't send are kept; list fields in `remove_pictures` to delete them.
     * An edited member ad goes back to moderation.
     */
    public function update(AnnouncementRequest $request, string $id)
    {
        $announcement = $this->findManageable($request, $id);
        $data = $request->validated();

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

        return response()->json([
            'message' => 'Annonce mise à jour avec succès.',
            'announcement' => $announcement->load(['categoryRelation', 'cityRelation']),
        ]);
    }

    /**
     * Delete an ad
     *
     * Only the owner or an admin.
     */
    public function destroy(Request $request, string $id)
    {
        $this->findManageable($request, $id)->delete();

        return response()->json(['message' => 'Annonce supprimée avec succès.']);
    }

    /**
     * List all ads (admin)
     *
     * Every ad, newest first, or only the ads waiting for validation with `status=pending` (oldest first).
     */
    public function adminIndex(Request $request)
    {
        $query = Announcement::with(['categoryRelation', 'cityRelation']);

        if ($request->query('status') === 'pending') {
            $query->where('is_validated', false)->oldest();
        } else {
            $query->latest();
        }

        return response()->json($query->paginate(self::PER_PAGE));
    }

    /**
     * Validate an ad (admin)
     *
     * Publishes a pending ad.
     */
    public function validateAnnouncement(string $id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update(['is_validated' => true]);

        return response()->json(['message' => 'Annonce validée avec succès.', 'announcement' => $announcement]);
    }

    private function filtered(Request $request): Builder
    {
        $query = Announcement::query()->with(['categoryRelation', 'cityRelation']);

        if ($search = trim((string) $request->query('search'))) {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function (Builder $q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
            });
        }

        $group = $request->query('group');
        if ($group && array_key_exists($group, Category::GROUPS)) {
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

    private function optionalUser(Request $request): ?User
    {
        return auth('sanctum')->user();
    }

    private function findManageable(Request $request, string $id): Announcement
    {
        $announcement = Announcement::findOrFail($id);

        abort_unless($announcement->canBeManagedBy($request->user()), 403, 'Action non autorisée.');

        return $announcement;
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
