@extends('layouts.ketua')
@section('title', 'Dashboard')

@section('content')
@php $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp' . number_format(abs($n), 0, ',', '.'); @endphp

<h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>

<div class="stats">
    <div class="stat"><small>TOTAL ANGGOTA</small><strong>{{ $totalAnggota }}</strong></div>
    <div class="stat"><small>SALDO KAS</small><strong>{{ $rp($saldo) }}</strong></div>
    <div class="stat"><small>BELUM BAYAR KAS</small><strong>{{ $belumBayar }}</strong></div>
</div>

<section class="panel">
    <div class="panel-head"><span>Aktivitas Terbaru Pengurus</span></div>
    <div class="panel-body">
        <table class="table">
            <thead>
                <tr><th>PENGURUS</th><th>AKTIVITAS</th><th>WAKTU</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody>
            @forelse ($aktivitas as $a)
                <tr>
                    <td><b>{{ $a->role_label }}</b>@if ($a->user)<br><small>{{ $a->user->name }}</small>@endif</td>
                    <td>{{ $a->deskripsi }}</td>
                    <td>{{ $a->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="center">
                        <button type="button" class="icon-btn" data-aktivitas title="Lihat detail"
                                data-pengurus="{{ $a->role_label }}{{ $a->user ? ' · ' . $a->user->name : '' }}"
                                data-waktu="{{ $a->created_at->translatedFormat('l, d F Y, H:i') }}"
                                data-deskripsi="{{ $a->deskripsi }}"
                                data-url="{{ $a->halaman_url }}">
                            <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada aktivitas pengurus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL DETAIL AKTIVITAS ============ --}}
<div class="modal" id="modal-aktivitas">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Detail Aktivitas</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div><label class="lbl">PENGURUS</label><p class="detail-val" id="a-pengurus">-</p></div>
                <div><label class="lbl">WAKTU</label><p class="detail-val" id="a-waktu">-</p></div>
            </div>
            <label class="lbl">AKTIVITAS</label>
            <p class="detail-val" id="a-deskripsi">-</p>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Tutup</button>
                <a href="#" class="btn-pink" id="a-buka" hidden>Buka Halaman</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/ketua/ketua.js') }}"></script>
@endpush