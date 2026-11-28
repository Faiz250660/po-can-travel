@extends('layouts.app')
@section('title', 'Detail Pemesanan')
@section('content')
@php $badge = ['pending' => 'warning', 'paid' => 'success', 'cancelled' => 'secondary']; @endphp
<div class="card shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between">
        <h5>Kode: {{ $booking->booking_code }}</h5>
        <span class="badge bg-{{ $badge[$booking->status] }} align-self-start">{{ ucfirst($booking->status) }}</span>
    </div>
    <p class="mb-1"><strong>{{ $booking->schedule->busRoute->origin }} → {{ $booking->schedule->busRoute->destination }}</strong></p>
    <p class="mb-1">{{ $booking->schedule->departure_at->translatedFormat('l, d F Y H:i') }} — {{ $booking->schedule->bus->name }}</p>
    <p>Total: <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>

    <table class="table table-sm">
        <thead><tr><th>Penumpang</th><th>NIK</th><th>Kursi</th></tr></thead>
        <tbody>@foreach ($booking->tickets as $t)
            <tr><td>{{ $t->passenger_name }}</td><td>{{ $t->passenger_id_number }}</td><td>{{ $t->seat_number }}</td></tr>
        @endforeach</tbody>
    </table>

    @if ($booking->status === 'pending')
        <form method="POST" action="{{ route('bookings.pay', $booking) }}" class="d-inline">@csrf
            <button class="btn btn-success">Bayar Sekarang</button></form>
        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="d-inline"
              onsubmit="return confirm('Batalkan pemesanan ini?')">@csrf
            <button class="btn btn-outline-danger">Batalkan</button></form>
    @elseif ($booking->status === 'paid')
        <div class="alert alert-success mb-0">Dibayar pada {{ $booking->paid_at->format('d M Y H:i') }}. Tunjukkan kode booking saat naik bus.</div>
    @endif
</div></div>
@endsection
