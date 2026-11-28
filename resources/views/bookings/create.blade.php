@extends('layouts.app')
@section('title', 'Pesan Tiket')
@section('content')
@php $visibleKeys = array_keys(old('passengers', [0 => []])); @endphp
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <h5>Detail Perjalanan</h5>
            <p class="mb-1"><strong>{{ $schedule->busRoute->origin }} → {{ $schedule->busRoute->destination }}</strong></p>
            <p class="mb-1">{{ $schedule->departure_at->translatedFormat('d F Y, H:i') }}</p>
            <p class="mb-1">{{ $schedule->bus->name }} ({{ $schedule->bus->bus_class }})</p>
            <p class="mb-1">Harga/kursi: <strong>Rp {{ number_format($schedule->price, 0, ',', '.') }}</strong></p>
            <p class="mb-0 small text-muted">Kursi terisi: {{ count($takenSeats) ? implode(', ', $takenSeats) : '-' }}</p>
        </div></div>
    </div>
    <div class="col-md-8">
        <form method="POST" action="{{ route('bookings.store', $schedule) }}">@csrf
            <h5>Data Penumpang (maks. 5)</h5>
            @for ($i = 0; $i < 5; $i++)
                @php $show = in_array($i, $visibleKeys); @endphp
                <div class="card shadow-sm mb-3 passenger-row {{ $show ? '' : 'd-none' }}"><div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>Penumpang</strong>
                        @if ($i > 0) <button type="button" class="btn btn-sm btn-outline-danger remove-passenger">Hapus</button> @endif
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-md-5"><label class="form-label small">Nama Lengkap</label>
                            <input name="passengers[{{ $i }}][name]" value="{{ old("passengers.$i.name") }}" class="form-control" {{ $show ? 'required' : 'disabled' }}></div>
                        <div class="col-md-4"><label class="form-label small">NIK (16 digit)</label>
                            <input name="passengers[{{ $i }}][id_number]" value="{{ old("passengers.$i.id_number") }}" maxlength="16" class="form-control" {{ $show ? 'required' : 'disabled' }}></div>
                        <div class="col-md-3"><label class="form-label small">Kursi</label>
                            <select name="passengers[{{ $i }}][seat_number]" class="form-select" {{ $show ? 'required' : 'disabled' }}>
                                <option value="">Pilih</option>
                                @for ($n = 1; $n <= $schedule->bus->total_seats; $n++)
                                    <option value="{{ $n }}" @disabled(in_array($n, $takenSeats)) @selected((int) old("passengers.$i.seat_number") === $n)>
                                        {{ $n }}{{ in_array($n, $takenSeats) ? ' (terisi)' : '' }}</option>
                                @endfor
                            </select></div>
                    </div>
                </div></div>
            @endfor
            <button type="button" id="add-passenger" class="btn btn-outline-primary btn-sm mb-3">+ Tambah Penumpang</button>
            <div><button class="btn btn-primary">Pesan Sekarang</button>
                <a href="javascript:history.back()" class="btn btn-link">Kembali</a></div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
const toggle = (row, on) => row.querySelectorAll('input,select').forEach(e => { e.disabled = !on; e.required = on; });
document.getElementById('add-passenger').addEventListener('click', () => {
    const row = document.querySelector('.passenger-row.d-none');
    if (row) { row.classList.remove('d-none'); toggle(row, true); }
});
document.querySelectorAll('.remove-passenger').forEach(b => b.addEventListener('click', () => {
    const row = b.closest('.passenger-row'); row.classList.add('d-none'); toggle(row, false);
}));
</script>
@endpush
