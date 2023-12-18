<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'city';

    protected $fillable = [
        'name',
        'zip_code',
    ];

    protected $casts = [
        'zip_code' => 'integer',
    ];

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'city', 'id');
    }
}
