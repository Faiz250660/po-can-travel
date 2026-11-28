@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="mb-3">Buat Akun</h4>
        <form method="POST" action="{{ route('register') }}">@csrf
            <div class="mb-3"><label class="form-label">Nama Lengkap</label>
                <input name="name" value="{{ old('name') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Nomor HP</label>
                <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="081234567890" required></div>
            <div class="mb-3"><label class="form-label">Kata Sandi (min. 8 karakter)</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="mt-3 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div></div>
</div></div>
@endsection
