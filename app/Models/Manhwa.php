<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manhwa extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'alternative_title',
        'synopsis',
        'cover_image',
        'author',
        'status',
        'release_year',
        'views',
    ];

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapters::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
