<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = ['bus_id', 'bus_route_id', 'departure_at', 'arrival_at', 'price', 'status'];

    protected $casts = [
        'departure_at' => 'datetime',
        'arrival_at'   => 'datetime',
        'price'        => 'decimal:2',
    ];

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function busRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function isBookable(): bool
    {
        return $this->status === 'scheduled' && $this->departure_at->isFuture();
    }

    public function availableSeats(): int
    {
        $sold = $this->tickets_count ?? $this->tickets()->count();

        return max(0, $this->bus->total_seats - $sold);
    }
}
