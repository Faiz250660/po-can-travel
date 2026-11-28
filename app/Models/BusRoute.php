<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    protected $table = 'bus_routes';

    protected $fillable = ['origin', 'destination', 'distance_km', 'duration_minutes'];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
