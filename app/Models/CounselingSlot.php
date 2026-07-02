<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CounselingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'max_appointments',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'max_appointments' => 'integer',
    ];

    /**
     * Get the reservations for the counseling slot.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Scope a query to only include active slots.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if the slot is available on a given date.
     */
    public function isAvailableOnDate($date): bool
    {
        $bookedCount = $this->reservations()
            ->whereDate('date', $date)
            ->where('status', '!=', 'cancelled')
            ->count();

        return $bookedCount < $this->max_appointments;
    }
}
