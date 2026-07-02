<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BibleVerse extends Model
{
    protected $table = 'bible_verses';

    protected $fillable = ['version_id', 'book_id', 'chapter', 'number', 'content'];

    /**
     * Get the version this verse belongs to.
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(BibleVersion::class, 'version_id');
    }

    /**
     * Get the book this verse belongs to.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(BibleBook::class, 'book_id');
    }
}
