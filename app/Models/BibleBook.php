<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BibleBook extends Model
{
    protected $table = 'bible_books';

    protected $fillable = ['code', 'name', 'abbreviation', 'testament', 'order'];

    /**
     * Get all verses belonging to this Bible book.
     */
    public function verses(): HasMany
    {
        return $this->hasMany(BibleVerse::class, 'book_id');
    }
}
