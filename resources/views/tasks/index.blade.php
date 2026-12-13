@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-heading"><div><div class="eyebrow">DASHBOARD HARIAN</div><h1>Daftar kegiatanmu</h1><p class="muted">Satu langkah kecil hari ini membantu targetmu tercapai.</p></div><a class="btn btn-primary" href="{{ route('tasks.create') }}">＋ Tambah tugas</a></div>
<div class="stats-grid"><div class="stat-card"><span>Total tugas</span><strong>{{ $stats['total'] }}</strong><small>Semua kegiatan</small></div><div class="stat-card"><span>Belum selesai</span><strong>{{ $stats['pending'] }}</strong><small>Masih perlu dikerjakan</small></div><div class="stat-card"><span>Selesai</span><strong>{{ $stats['completed'] }}</strong><small>Kerja bagus!</small></div></div>
<section class="panel"><form method="GET" action="{{ route('tasks.index') }}" class="filters"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama tugas...">
<select name="status"><option value="">Semua status</option><option value="pending" @selected(request('status')==='pending')>Belum selesai</option><option value="completed" @selected(request('status')==='completed')>Selesai</option></select>
<select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)request('category')===(string)$category->id)>{{ $category->name }}</option>@endforeach</select>
<button class="btn btn-dark">Terapkan</button><a class="btn btn-light" href="{{ route('tasks.index') }}">Reset</a></form>
@if($tasks->isEmpty())<div class="empty-state"><div class="empty-icon">✦</div><h2>Belum ada tugas di sini</h2><p class="muted">Tambahkan kegiatan pertamamu untuk mulai mengatur hari.</p><a class="btn btn-primary" href="{{ route('tasks.create') }}">Tambah tugas</a></div>
@else<div class="task-list">@foreach($tasks as $task)<article class="task-item {{ $task->status==='completed' ? 'is-done' : '' }}">
<form method="POST" action="{{ route('tasks.toggle', $task) }}">@csrf @method('PATCH')<button class="round-check" title="Ubah status">{{ $task->status==='completed' ? '✓' : '' }}</button></form>
<div class="task-main"><h3>{{ $task->title }}</h3>@if($task->description)<p>{{ $task->description }}</p>@endif<div class="task-meta"><span class="category-tag">{{ $task->category?->name ?? 'Tanpa kategori' }}</span><span class="priority {{ $task->priority }}">Prioritas {{ $task->priority==='high'?'tinggi':($task->priority==='medium'?'sedang':'rendah') }}</span>@if($task->due_date)<span>Deadline {{ $task->due_date->format('d M Y') }}</span>@endif</div></div>
<div class="task-actions"><span class="status-tag {{ $task->status }}">{{ $task->status==='completed'?'Selesai':'Belum selesai' }}</span><a href="{{ route('tasks.edit', $task) }}">Edit</a><form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="link-danger">Hapus</button></form></div>
</article>@endforeach</div>@endif</section>
@endsection
