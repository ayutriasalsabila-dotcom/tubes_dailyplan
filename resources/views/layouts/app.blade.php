<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DailyPlan') | DailyPlan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar"><a class="brand" href="{{ auth()->check() ? route('tasks.index') : route('login') }}"><span class="brand-mark">✓</span> DailyPlan</a>
    @auth <div class="top-actions"><span class="welcome">Halo, {{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-light btn-small">Keluar</button></form></div> @endauth
</header>
<main class="container">
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert error"><strong>Periksa kembali isianmu:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="footer">DailyPlan · Atur kegiatanmu dengan lebih terarah.</footer>
</body></html>
