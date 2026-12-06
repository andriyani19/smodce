@extends('layouts.sekretaris')
@section('title', 'Dashboard')

@section('content')
<h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>

<div class="stats">
    <div class="stat"><small>TOTAL ANGGOTA</small><strong>{{ $totalAnggota }}</strong></div>
    <div class="stat"><small>KEGIATAN BULAN INI</small><strong>{{ $kegiatanBulanIni }}</strong></div>
    <div class="stat"><small>KEGIATAN MENDATANG</small><strong>{{ $kegiatanMendatang }}</strong></div>
</div>

@include('sekretaris.anggota._panel')
@include('sekretaris.anggota._modals')
@endsection