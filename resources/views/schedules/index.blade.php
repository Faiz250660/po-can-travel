@extends('layouts.app')
@section('title', 'Hasil Pencarian')
@section('content')
<div class="card shadow-sm mb-4"><div class="card-body">@include('schedules._search_form')</div></div>

<h5 class="mb-3">{{ $search['origin'] }} → {{ $search['destination'] }}
    <small class="text-muted">({{ \Carbon\Carbon::parse($search['date'])->translatedFormat('d F Y') }})</small></h5>

@forelse ($schedules as $s)
    <div class="card shadow-sm mb-3"><div class="card-body d-md-flex justify-content-between align-items-center">
        <div>
            <div class="fw-bold">{{ $s->bus->name }} <span class="badge bg-secondary">{{ $s->bus->bus_class }}</span></div>
            <div>{{ $s->departure_at->format('H:i') }} → {{ $s->arrival_at->format('H:i') }}
                <small class="text-muted">({{ intdiv($s->busRoute->duration_minutes, 60) }} jam {{ $s->busRoute->duration_minutes % 60 }} menit)</small></div>
            <small class="text-muted">{{ $s->bus->facilities }}</small>
        </div>
        <div class="text-md-end mt-3 mt-md-0">
            <div class="fs-5 fw-bold text-primary">Rp {{ number_format($s->price, 0, ',', '.') }}</div>
            <div class="small mb-2">Sisa kursi: <strong>{{ $s->availableSeats() }}</strong></div>
            @if ($s->availableSeats() > 0)
                <a href="{{ route('bookings.create', $s) }}" class="btn btn-primary btn-sm">Pesan</a>
            @else
                <button class="btn btn-secondary btn-sm" disabled>Penuh</button>
            @endif
        </div>
    </div></div>
@empty
    <div class="alert alert-info">Tidak ada jadwal untuk pencarian ini.</div>
@endforelse
@endsection
