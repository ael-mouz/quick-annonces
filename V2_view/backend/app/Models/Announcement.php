<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcement';

    public const PICTURES = ['picture_1', 'picture_2', 'picture_3', 'picture_4', 'picture_5'];

    protected $fillable = [
        'user_id',
        'username',
        'email',
        'phone',
        'category',
        'city',
        'title',
        'description',
        'price',
        'picture_1',
        'picture_2',
        'picture_3',
        'picture_4',
        'picture_5',
        'is_validated',
    ];

    protected $casts = [
        'category' => 'integer',
        'city' => 'integer',
        'price' => 'float',
        'is_validated' => 'boolean',
    ];

    protected $appends = ['picture_urls', 'picture_urls_by_field', 'cover_url'];

    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category', 'id');
    }

    public function cityRelation()
    {
        return $this->belongsTo(City::class, 'city', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOwnedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->user_id ? $this->user_id === $user->id : $this->username === $user->username;
    }

    public function canBeManagedBy(?User $user): bool
    {
        return $user && ($user->isAdmin() || $this->isOwnedBy($user));
    }

    public static function pictureUrl(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        $relative = 'images/' . ltrim(str_replace(['images\\', 'images/'], '', $value), '/');

        return file_exists(public_path($relative)) ? asset($relative) : asset('img/placeholder.svg');
    }

    public function getPictureUrlsAttribute(): array
    {
        return collect(self::PICTURES)
            ->map(fn ($field) => self::pictureUrl($this->{$field}))
            ->filter()
            ->values()
            ->all();
    }

    public function getPictureUrlsByFieldAttribute(): array
    {
        return collect(self::PICTURES)
            ->mapWithKeys(fn ($field) => [$field => self::pictureUrl($this->{$field})])
            ->all();
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->picture_urls[0] ?? asset('img/placeholder.svg');
    }
}
