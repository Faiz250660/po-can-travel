<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with('schedule.busRoute', 'schedule.bus')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Schedule $schedule)
    {
        abort_unless($schedule->isBookable(), 404, 'Jadwal tidak tersedia.');

        $schedule->load('bus', 'busRoute');
        $takenSeats = $schedule->tickets()->pluck('seat_number')->all();

        return view('bookings.create', compact('schedule', 'takenSeats'));
    }

    public function store(StoreBookingRequest $request, Schedule $schedule)
    {
        abort_unless($schedule->isBookable(), 404, 'Jadwal tidak tersedia.');

        $passengers = array_values($request->validated()['passengers']);
        $seats = collect($passengers)->pluck('seat_number')->map(fn ($s) => (int) $s);

        if ($seats->max() > $schedule->bus->total_seats) {
            throw ValidationException::withMessages([
                'passengers' => 'Nomor kursi melebihi kapasitas bus (' . $schedule->bus->total_seats . ' kursi).',
            ]);
        }

        try {
            $booking = DB::transaction(function () use ($schedule, $passengers, $seats) {
                // Lock jadwal supaya pemesanan bersamaan diproses berurutan
                $locked = Schedule::whereKey($schedule->id)->lockForUpdate()->first();

                $taken = $locked->tickets()->whereIn('seat_number', $seats)->pluck('seat_number');
                if ($taken->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'passengers' => 'Kursi nomor ' . $taken->implode(', ') . ' sudah dipesan.',
                    ]);
                }

                $booking = Booking::create([
                    'booking_code'     => 'PCT-' . strtoupper(Str::random(8)),
                    'user_id'          => auth()->id(),
                    'schedule_id'      => $locked->id,
                    'total_passengers' => count($passengers),
                    'total_price'      => $locked->price * count($passengers),
                    'status'           => 'pending',
                ]);

                foreach ($passengers as $p) {
                    $booking->tickets()->create([
                        'schedule_id'         => $locked->id,
                        'passenger_name'      => $p['name'],
                        'passenger_id_number' => $p['id_number'],
                        'seat_number'         => $p['seat_number'],
                    ]);
                }

                return $booking;
            });
        } catch (QueryException $e) {
            // Unique(schedule_id, seat_number) sebagai pengaman terakhir
            return back()->withInput()->with('error', 'Kursi baru saja dipesan orang lain. Silakan pilih kursi lain.');
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function show(Booking $booking)
    {
        $this->authorizeOwner($booking);
        $booking->load('tickets', 'schedule.busRoute', 'schedule.bus');

        return view('bookings.show', compact('booking'));
    }

    public function pay(Booking $booking)
    {
        $this->authorizeOwner($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pemesanan ini tidak dapat dibayar.');
        }

        // Simulasi pembayaran (bisa diganti integrasi Midtrans/Xendit)
        $booking->update(['status' => 'paid', 'paid_at' => now()]);

        return back()->with('success', 'Pembayaran berhasil. E-tiket Anda sudah aktif.');
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeOwner($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan berstatus pending yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            $booking->tickets()->delete(); // kursi kembali tersedia
            $booking->update(['status' => 'cancelled']);
        });

        return redirect()->route('bookings.index')->with('success', 'Pemesanan dibatalkan.');
    }

    private function authorizeOwner(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
    }
}
