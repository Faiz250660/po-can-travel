<form method="GET" action="{{ route('schedules.search') }}" class="row g-3 align-items-end">
    <div class="col-md-3"><label class="form-label">Asal</label>
        <select name="origin" class="form-select" required>
            <option value="">Pilih kota</option>
            @foreach ($cities as $c)
                <option value="{{ $c }}" @selected(old('origin', $search['origin'] ?? '') === $c)>{{ $c }}</option>
            @endforeach
        </select></div>
    <div class="col-md-3"><label class="form-label">Tujuan</label>
        <select name="destination" class="form-select" required>
            <option value="">Pilih kota</option>
            @foreach ($cities as $c)
                <option value="{{ $c }}" @selected(old('destination', $search['destination'] ?? '') === $c)>{{ $c }}</option>
            @endforeach
        </select></div>
    <div class="col-md-3"><label class="form-label">Tanggal Berangkat</label>
        <input type="date" name="date" min="{{ now()->toDateString() }}"
               value="{{ old('date', $search['date'] ?? now()->toDateString()) }}" class="form-control" required></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Cari Tiket</button></div>
</form>
