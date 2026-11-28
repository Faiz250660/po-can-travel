<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    protected $fillable = ['name', 'plate_number', 'bus_class', 'total_seats', 'facilities'];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
