@extends('layouts.ketua')
@section('title', 'Manajemen Kegiatan')

@section('content')
<h1 class="page-title">Manajemen Kegiatan</h1>

<section class="panel">
    <div class="panel-head"><span>Data Kegiatan</span></div>
    <div class="panel-body">
        <div class="toolbar kt">
            <select id="kg-kategori">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Kegiatan::KATEGORI as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            <input type="text" id="kg-search" placeholder="Cari nama kegiatan">
            <span class="count">[<b id="kg-count">{{ $kegiatans->count() }}</b>] Kegiatan</span>
        </div>

        <table class="table">
            <thead>
                <tr><th>NAMA KEGIATAN</th><th>KATEGORI</th><th>TANGGAL</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="kg-tbody">
            @forelse ($kegiatans as $k)
                <tr data-search="{{ mb_strtolower($k->nama_kegiatan) }}"
                    data-kategori="{{ $k->kategori }}"
                    data-json="{{ json_encode($k->cardData(), JSON_UNESCAPED_UNICODE) }}">
                    <td><b>{{ $k->nama_kegiatan }}</b></td>
                    <td><span class="badge kat-{{ $k->kategori }}">{{ $k->kategori_label }}</span></td>
                    <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-kegiatan title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data kegiatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL DETAIL KEGIATAN ============ --}}
<div class="modal" id="modal-kegiatan">
    <div class="kcard">
        <div class="kcard-head">Detail Kegiatan</div>
        <div class="kcard-body">
            <div class="kcard-photo">
                <img id="g-foto" alt="" hidden>
                <span id="g-foto-ph">Foto Kegiatan</span>
            </div>
            <h3 id="g-nama">-</h3>
            <div class="kcard-meta">
                <span class="badge" id="g-kat">-</span>
                <span id="g-tgl">-</span>
            </div>
            <p class="kcard-desc" id="g-desk">-</p>
            <span class="kcard-label">Kehadiran</span>
            <div class="chips" id="g-hadir"></div>
        </div>
        <div class="kcard-foot">
            <button type="button" class="btn-outline" data-close>Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/ketua/kegiatan.js') }}"></script>
@endpush