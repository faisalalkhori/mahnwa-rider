<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapters extends Model
{
    protected $fillable = [
        'manhwa_id',
        'chapter_number',
        'title',
        'slug',
        'views',
        'released_at',
    ];

    protected $casts = [
        'released_at' => 'datetime',
    ];

    public function manhwa(): BelongsTo
    {
        return $this->belongsTo(Manhwa::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Chapter_pages::class)->orderBy('page_number');
    }
}
