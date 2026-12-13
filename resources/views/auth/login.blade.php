@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-wrap"><section class="auth-card"><div class="eyebrow">SELAMAT DATANG KEMBALI</div><h1>Masuk ke DailyPlan</h1><p class="muted">Lanjutkan mengatur kegiatan dan target harianmu.</p>
<form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"></label>
<label>Password<input type="password" name="password" required placeholder="Masukkan password"></label>
<label class="checkline"><input type="checkbox" name="remember"> Ingat saya</label>
<button class="btn btn-primary btn-full">Masuk</button></form>
<p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p></section></div>
@endsection
