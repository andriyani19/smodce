@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>

<div class="stats">
    <div class="stat"><small>TOTAL PENGURUS</small><strong>{{ $total }}</strong></div>
    <div class="stat"><small>SEKRETARIS</small><strong>{{ $perRole['sekretaris'] ?? 0 }}</strong></div>
    <div class="stat"><small>BENDAHARA</small><strong>{{ $perRole['bendahara'] ?? 0 }}</strong></div>
</div>

<section class="panel">
    <div class="panel-head">
        <span>Pengurus Terbaru</span>
        <a href="{{ route('admin.pengurus.index') }}" class="btn-pink">Kelola</a>
    </div>
    <div class="panel-body">
        <table class="table">
            <thead><tr><th>NAMA LENGKAP</th><th>ROLE</th><th>GMAIL</th></tr></thead>
            <tbody>
            @forelse ($terbaru as $p)
                <tr><td>{{ $p->name }}</td><td>{{ $p->role_label }}</td><td>{{ $p->email }}</td></tr>
            @empty
                <tr><td colspan="3" class="center">Belum ada pengurus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection