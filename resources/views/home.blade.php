@extends('layouts.app')
@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded shadow-sm">
    <h2 class="fw-bold">Pesan tiket bus, cepat dan mudah</h2>
    <p class="text-muted">Cari rute, pilih kursi, dan pesan tiket dalam hitungan menit.</p>
    @include('schedules._search_form', ['search' => []])
</div>
@endsection
