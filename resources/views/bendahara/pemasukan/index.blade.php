@extends('layouts.bendahara')
@section('title', 'Data Pemasukan')

@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

<h1 class="page-title">Data Pemasukan</h1>

@if ($errors->any())
    <div class="form-errors" style="margin-bottom:10px">
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel">
    <div class="panel-head">
        <span>Data Pemasukan</span>
        <button type="button" class="btn-pink" data-open="modal-tambah">+ Tambah Pemasukan</button>
    </div>
    <div class="panel-body">
        <form method="GET" action="{{ route('bendahara.pemasukan.index') }}" class="toolbar kt">
            <select name="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach ($bulanList as $ym => $label)
                    <option value="{{ $ym }}" @selected($bulan === $ym)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Pemasukan::KATEGORI as $v => $l)
                    <option value="{{ $v }}" @selected($kategori === $v)>{{ $l }}</option>
                @endforeach
            </select>
            <span class="count">Total: <b>{{ $rp($total) }}</b></span>
        </form>

        <table class="table">
            <thead>
                <tr><th>TANGGAL</th><th>KATEGORI</th><th>CATATAN</th><th>JUMLAH</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="tbody">
            @forelse ($pemasukans as $p)
                <tr data-json="{{ json_encode($p->formData(), JSON_UNESCAPED_UNICODE) }}"
                    data-update-url="{{ route('bendahara.pemasukan.update', $p) }}">
                    <td>{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                    <td><span class="badge kat-{{ $p->kategori }}">{{ $p->kategori_label }}</span></td>
                    <td>{{ $p->catatan ?: '-' }}</td>
                    <td class="money">{{ $rp($p->jumlah) }}</td>
                    <td class="center">
                        <div class="aksi">
                            @if ($p->kategori !== 'kas_anggota')
                                <button type="button" class="icon-btn edit" data-edit title="Edit">
                                    <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                                </button>
                            @endif
                            <form method="POST" action="{{ route('bendahara.pemasukan.destroy', $p) }}"
                                  onsubmit="return confirm('{{ $p->kategori === 'kas_anggota' ? 'Hapus pemasukan ini? Pembayaran kas terkait akan kembali menjadi tunggakan.' : 'Hapus pemasukan ini?' }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn del" title="Hapus">
                                    <iconify-icon icon="mdi:trash-can-outline"></iconify-icon>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Belum ada data pemasukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL TAMBAH ============ --}}
<div class="modal" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Pemasukan Baru</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('bendahara.pemasukan.store') }}" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            <p class="hint">Kas anggota dicatat lewat menu Dashboard, bukan di sini.</p>
            @include('bendahara.pemasukan._fields')
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL EDIT ============ --}}
<div class="modal" id="modal-edit">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Pemasukan</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="#" class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_id" value="">
            @include('bendahara.pemasukan._fields')
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

@if ($errors->any() && old('_form'))
    <div id="reopen" hidden
         data-form="{{ old('_form') }}"
         data-id="{{ old('_id') }}"
         data-old="{{ json_encode(old(), JSON_UNESCAPED_UNICODE) }}"></div>
@endif
@endsection