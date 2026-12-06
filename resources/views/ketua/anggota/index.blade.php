@extends('layouts.ketua')
@section('title', 'Data Anggota')

@section('content')
<h1 class="page-title">Data Anggota</h1>

<section class="panel">
    <div class="panel-head"><span>Data Anggota</span></div>
    <div class="panel-body">
        <div class="toolbar">
            <input type="text" id="search" placeholder="Cari nama anggota">
            <span>[<b id="count">{{ $anggotas->count() }}</b>] Anggota</span>
        </div>

        <table class="table">
            <thead>
                <tr><th>NAMA PANGGUNG</th><th>NAMA LENGKAP</th><th>TANGGAL LAHIR</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="tbody">
            @forelse ($anggotas as $a)
                <tr data-search="{{ strtolower($a->nama_panggung . ' ' . $a->nama_lengkap) }}"
                    data-json="{{ json_encode($a->cardData(), JSON_UNESCAPED_UNICODE) }}">
                    <td>{{ $a->nama_panggung }}</td>
                    <td>{{ $a->nama_lengkap }}</td>
                    <td>{{ $a->tanggal_lahir->translatedFormat('d F Y') }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-detail title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data anggota.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL DETAIL (KARTU ANGGOTA, hanya lihat) ============ --}}
<div class="modal" id="modal-detail">
    <div class="idcard">
        <div class="idcard-head">
            <span>Kartu Anggota</span>
            <span>SMANIC</span>
        </div>
        <div class="idcard-body">
            <div class="idcard-photo">
                <img id="d-foto" alt="" hidden>
                <span id="d-foto-ph">foto</span>
            </div>
            <div class="idcard-info">
                <small>NAMA PANGGUNG</small>
                <h3 id="d-panggung">-</h3>

                <small>NAMA LENGKAP</small>
                <p id="d-lengkap">-</p>

                <div class="idcard-two">
                    <div><small>TANGGAL LAHIR</small><p id="d-lahir">-</p></div>
                    <div><small>ROLE MODEL</small><p id="d-role">-</p></div>
                </div>

                <small>QUOTES</small>
                <p id="d-quotes" class="quote">-</p>

                <small>INSTAGRAM</small>
                <p id="d-ig">-</p>
            </div>
            <div class="idcard-emoji" id="d-emoji">✨</div>
        </div>
        <div class="idcard-foot">
            <div class="barcode-wrap">
                <svg class="barcode-svg" id="d-barcode"></svg>
                <small id="d-kode">SMD-0000</small>
            </div>
            <div class="idcard-actions">
                <button type="button" class="btn-outline" data-close>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection