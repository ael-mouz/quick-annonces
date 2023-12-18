<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';

    /**
     * Main category groups shown in the navigation bar.
     * slug => value stored in the "cat" column.
     */
    public const GROUPS = [
        'immobilier' => 'immobilier',
        'multimedia' => 'multimedia',
        'maison' => 'maison',
        'vehicules' => 'vehicules',
        'emploi' => 'emploi & services',
        'objects' => 'objects personnels',
    ];

    public const GROUP_LABELS = [
        'immobilier' => 'Immobilier',
        'multimedia' => 'Multimédia',
        'maison' => 'Maison',
        'vehicules' => 'Véhicules',
        'emploi' => 'Emploi & Services',
        'objects' => 'Objets personnels',
    ];

    protected $fillable = [
        'cat',
        'sub_cat',
        'description',
    ];

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'category', 'id');
    }
}
