<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sermon extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sermons';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'youtube_video_id',
        'preached_at',
        'passage',
        'series',
        'speaker',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'preached_at' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active sermons.
     *
     * @param  Builder  $query
     * @return Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to sort sermons by most recent preached date.
     *
     * @param  Builder  $query
     * @return Builder
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('preached_at', 'desc')->orderBy('id', 'desc');
    }
}
