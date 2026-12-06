@extends('layouts.bendahara')
@section('title', 'Dashboard')

@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

<h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>

<div class="stats">
    <div class="stat"><small>SALDO KAS</small><strong>{{ $rp($saldo) }}</strong></div>
    <div class="stat"><small>PEMASUKAN BULAN INI</small><strong>{{ $rp($pemasukanBulanIni) }}</strong></div>
    <div class="stat"><small>PENGELUARAN BULAN INI</small><strong>{{ $rp($pengeluaranBulanIni) }}</strong></div>
    <div class="stat"><small>BELUM BAYAR KAS</small><strong>{{ $rp($belumBayarKas) }}</strong></div>
</div>

@if ($errors->any())
    <div class="form-errors" style="margin-bottom:10px">
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel">
    <div class="panel-head">
        <span>Tunggakan Kas Anggota</span>
        <button type="button" class="btn-pink" data-open="modal-bayar">+ Catat Pembayaran</button>
    </div>
    <div class="panel-body">
        <div class="toolbar">
            <small>Kas per pertemuan: <b>{{ $rp(\App\Models\Pemasukan::KAS_PER_PERTEMUAN) }}</b></small>
            <span>[<b>{{ $tunggakan->count() }}</b>] Anggota Menunggak</span>
        </div>

        <table class="table">
            <thead>
                <tr><th>NAMA</th><th>BELUM BAYAR</th><th>TOTAL TUNGGAKAN</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody>
            @forelse ($tunggakan as $a)
                <tr>
                    <td><b>{{ $a->nama_panggung }}</b><br><small>{{ $a->nama_lengkap }}</small></td>
                    <td>{{ $a->belum_bayar }} Pertemuan</td>
                    <td class="money">{{ $rp($a->total_tunggakan) }}</td>
                    <td class="center">
                        <button type="button" class="btn-outline btn-sm" data-bayar
                                data-anggota="{{ $a->id }}" data-belum="{{ $a->belum_bayar }}">
                            Bayar tunggakan
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center lunas">
                        @if ($totalPertemuan === 0)
                            Belum ada pertemuan rutin yang tercatat di absensi.
                        @else
                            Semua anggota sudah lunas 🎉
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL CATAT PEMBAYARAN ============ --}}
<div class="modal" id="modal-bayar" data-tarif="{{ \App\Models\Pemasukan::KAS_PER_PERTEMUAN }}">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Catat Pembayaran Kas</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('bendahara.kas.bayar') }}" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="bayar">
            <p class="hint">Pembayaran melunasi pertemuan terlama yang belum dibayar, lalu otomatis masuk ke Data Pemasukan.</p>

            <label class="lbl">ANGGOTA</label>
            <select name="anggota_id" id="b-anggota" required>
                <option value="">Pilih anggota yang menunggak</option>
                @foreach ($tunggakan as $a)
                    <option value="{{ $a->id }}" data-belum="{{ $a->belum_bayar }}">
                        {{ $a->nama_panggung }} – {{ $a->nama_lengkap }} ({{ $a->belum_bayar }} pertemuan)
                    </option>
                @endforeach
            </select>

            <label class="lbl">JUMLAH PERTEMUAN YANG DIBAYAR</label>
            <input type="number" name="jumlah_pertemuan" id="b-jumlah" min="1" value="1" required>
            <p class="hint" id="b-total" style="margin-top:6px"></p>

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