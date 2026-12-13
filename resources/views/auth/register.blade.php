@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="auth-wrap"><section class="auth-card"><div class="eyebrow">MULAI RENCANAKAN HARI</div><h1>Buat akun</h1><p class="muted">Simpan daftar kegiatanmu dalam satu tempat.</p>
<form method="POST" action="{{ route('register.store') }}" class="form-stack">@csrf
<label>Nama<input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama kamu"></label>
<label>Email<input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"></label>
<label>Password<input type="password" name="password" required placeholder="Minimal 8 karakter"></label>
<label>Konfirmasi password<input type="password" name="password_confirmation" required placeholder="Ulangi password"></label>
<button class="btn btn-primary btn-full">Buat akun</button></form>
<p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p></section></div>
@endsection
