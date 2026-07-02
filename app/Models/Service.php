<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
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
        'type',
        'virtual_link',
        'schedule_days',
        'schedule_time',
        'schedule_end_time',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'schedule_days' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the location associated with this service.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Calculate the next occurrence of this service within the next 7 days.
     */
    public function getNextOccurrence(?Carbon $from = null): ?Carbon
    {
        $from = $from ? $from->copy() : Carbon::now();

        if (empty($this->schedule_days) || ! $this->schedule_time) {
            return null;
        }

        for ($i = 0; $i <= 7; $i++) {
            $candidate = $from->copy()->addDays($i);
            $dayName = $candidate->format('l'); // e.g., 'Sunday', 'Monday', etc.

            if (in_array($dayName, $this->schedule_days)) {
                $candidate->setTimeFromTimeString($this->schedule_time);

                // Check if the service occurrence has not ended yet.
                // If schedule_end_time is defined, the limit is the end time.
                // Otherwise, the limit is the start time.
                $limitTime = $this->schedule_end_time ?: $this->schedule_time;
                $limitDateTime = $candidate->copy()->setTimeFromTimeString($limitTime);

                if ($limitDateTime->greaterThanOrEqualTo($from)) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}
