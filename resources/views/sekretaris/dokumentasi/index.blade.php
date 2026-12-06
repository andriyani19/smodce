@extends('layouts.sekretaris')
@section('title', 'Dokumentasi Kegiatan')

@section('content')
<h1 class="page-title">Dokumentasi</h1>

<section class="panel">
    <div class="panel-head">
        <span>Galeri Dokumentasi</span>
        <button type="button" class="btn-pink" data-open="modal-d-tambah">+ Upload Foto / Video</button>
    </div>
    <div class="panel-body">
        <div class="toolbar kt">
            <select id="d-filter">
                <option value="">Bulan</option>
                @foreach ($bulans as $val => $label)
                    <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" id="d-search" placeholder="Cari nama dokumentasi">
            <span class="count">[<b id="d-count">{{ $items->count() }}</b>] Foto / Video</span>
        </div>

        <div class="gallery" id="d-grid">
            @foreach ($items as $d)
                <figure class="gitem"
                        data-search="{{ mb_strtolower($d->nama) }}"
                        data-bulan="{{ $d->created_at->format('Y-m') }}"
                        data-json="{{ json_encode($d->cardData(), JSON_UNESCAPED_UNICODE) }}"
                        data-update-url="{{ route('sekretaris.dokumentasi.update', $d) }}">
                    <button type="button" class="gthumb" data-d-view title="Lihat">
                        @if ($d->is_video)
                            <video src="{{ $d->file_url }}#t=0.1" preload="metadata" muted></video>
                            <span class="play"><iconify-icon icon="mdi:play-circle"></iconify-icon></span>
                        @else
                            <img src="{{ $d->file_url }}" alt="{{ $d->nama }}" loading="lazy">
                        @endif
                    </button>
                    <figcaption>
                        <span class="gname" title="{{ $d->nama }}">{{ $d->nama }}</span>
                        <span class="gact">
                            <button type="button" class="mini" data-d-edit title="Edit">
                                <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                            </button>
                            <form method="POST" action="{{ route('sekretaris.dokumentasi.destroy', $d) }}"
                                  onsubmit="return confirm('Hapus dokumentasi {{ addslashes($d->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="mini" title="Hapus">
                                    <iconify-icon icon="mdi:trash-can-outline"></iconify-icon>
                                </button>
                            </form>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <p class="center empty-note" id="d-empty" @if ($items->isNotEmpty()) hidden @endif>
            Belum ada dokumentasi. Klik "+ Upload Foto / Video" untuk menambah.
        </p>
    </div>
</section>

{{-- ============ MODAL UPLOAD ============ --}}
<div class="modal" id="modal-d-tambah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Dokumentasi Baru</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('sekretaris.dokumentasi.store') }}"
              enctype="multipart/form-data" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            @include('sekretaris.dokumentasi._fields')
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL EDIT ============ --}}
<div class="modal" id="modal-d-edit">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Dokumentasi</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="#" enctype="multipart/form-data" class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_id" value="">
            <p class="hint">Kosongkan file jika tidak ingin menggantinya.</p>
            @include('sekretaris.dokumentasi._fields')
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL PRATINJAU ============ --}}
<div class="modal" id="modal-d-view">
    <div class="vbox">
        <div class="modal-head">
            <h3 id="dv-nama">-</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <div class="vbody" id="dv-body"></div>
    </div>
</div>

@if ($errors->any() && old('_form'))
    <div id="d-reopen" hidden
         data-form="{{ old('_form') }}"
         data-id="{{ old('_id') }}"
         data-nama="{{ old('nama') }}"></div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/sekretaris/dokumentasi.js') }}"></script>
@endpush