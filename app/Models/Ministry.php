<?php

namespace App\Models;

use App\Services\MinistryScheduleParser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ministry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'location_id',
        'schedule_text',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the location associated with this ministry.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Calculate the next occurrence of this ministry.
     */
    public function getNextOccurrence(?Carbon $from = null): ?Carbon
    {
        return (new MinistryScheduleParser)->getNextOccurrence($this->schedule_text, $from);
    }
}
