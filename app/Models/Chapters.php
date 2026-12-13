<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapters extends Model
{
    protected $fillable = [
        'chapter_id',
        'manhwa_id',
        'chapter_number',
        'title',
        'slug',
        'views',
        'prev_chapter_id',
        'next_chapter_id',
        'released_at',
    ];

    protected $casts = [
        'chapter_number' => 'decimal:2',
        'views' => 'integer',
        'released_at' => 'datetime',
    ];

    public function pages(): HasMany
    {
        return $this->hasMany(Chapter_pages::class, 'chapter_id', 'chapter_id')
            ->orderBy('page_number');
    }
}