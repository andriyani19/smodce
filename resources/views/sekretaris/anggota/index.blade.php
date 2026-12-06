@extends('layouts.sekretaris')
@section('title', 'Data Anggota')

@section('content')
<h1 class="page-title underline">Data Anggota</h1>

@include('sekretaris.anggota._panel')
@include('sekretaris.anggota._modals')
@endsection