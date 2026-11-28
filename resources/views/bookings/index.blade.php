@extends('layouts.app')
@section('title', 'Tiket Saya')
@section('content')
<h4 class="mb-3">Tiket Saya</h4>
@php $badge = ['pending' => 'warning', 'paid' => 'success', 'cancelled' => 'secondary']; @endphp
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
    <thead><tr><th>Kode</th><th>Rute</th><th>Berangkat</th><th>Penumpang</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($bookings as $b)
        <tr>
            <td>{{ $b->booking_code }}</td>
            <td>{{ $b->schedule->busRoute->origin }} → {{ $b->schedule->busRoute->destination }}</td>
            <td>{{ $b->schedule->departure_at->format('d M Y H:i') }}</td>
            <td>{{ $b->total_passengers }}</td>
            <td>Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
            <td><span class="badge bg-{{ $badge[$b->status] }}">{{ ucfirst($b->status) }}</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('bookings.show', $b) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada pemesanan.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $bookings->links() }}
@endsection
