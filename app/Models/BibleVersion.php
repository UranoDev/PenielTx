<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BibleVersion extends Model
{
    protected $table = 'bible_versions';

    protected $fillable = ['code', 'name', 'api_id'];

    /**
     * Get all verses belonging to this Bible version.
     */
    public function verses(): HasMany
    {
        return $this->hasMany(BibleVerse::class, 'version_id');
    }
}
