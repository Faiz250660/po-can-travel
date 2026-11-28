<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchScheduleRequest;
use App\Models\BusRoute;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    public function index()
    {
        return view('home', ['cities' => $this->cities()]);
    }

    public function search(SearchScheduleRequest $request)
    {
        $v = $request->validated();

        $schedules = Schedule::with(['bus', 'busRoute'])
            ->withCount('tickets')
            ->where('status', 'scheduled')
            ->where('departure_at', '>', now())
            ->whereDate('departure_at', $v['date'])
            ->whereHas('busRoute', fn ($q) => $q->where('origin', $v['origin'])
                ->where('destination', $v['destination']))
            ->orderBy('departure_at')
            ->get();

        return view('schedules.index', [
            'schedules' => $schedules,
            'cities'    => $this->cities(),
            'search'    => $v,
        ]);
    }

    private function cities()
    {
        return BusRoute::select('origin as city')
            ->union(BusRoute::select('destination as city'))
            ->orderBy('city')
            ->pluck('city');
    }
}
