@extends('layouts.ketua')
@section('title', 'Keuangan')

@section('content')
@php $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp' . number_format(abs($n), 0, ',', '.'); @endphp

<h1 class="page-title">Keuangan</h1>

<div class="stats">
    <div class="stat"><small>SALDO KAS</small><strong>{{ $rp($saldo) }}</strong></div>
    <div class="stat"><small>PEMASUKAN BULAN INI</small><strong>{{ $rp($pemasukanBulanIni) }}</strong></div>
    <div class="stat"><small>PENGELUARAN BULAN INI</small><strong>{{ $rp($pengeluaranBulanIni) }}</strong></div>
</div>

<section class="panel">
    <div class="panel-head"><span>Transaksi Kas</span></div>
    <div class="panel-body">
        <form method="GET" action="{{ route('ketua.keuangan.index') }}" class="toolbar kt">
            <select name="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach ($bulanList as $ym => $label)
                    <option value="{{ $ym }}" @selected($bulan === $ym)>{{ $label }}</option>
                @endforeach
            </select>
            <span class="count">[<b>{{ $transaksi->count() }}</b>] Transaksi</span>
        </form>

        <table class="table">
            <thead>
                <tr><th>TANGGAL</th><th>KETERANGAN</th><th>JENIS</th><th>JUMLAH</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody>
            @forelse ($transaksi as $t)
                <tr data-json="{{ json_encode($t, JSON_UNESCAPED_UNICODE) }}">
                    <td>{{ $t['tanggal_fmt'] }}</td>
                    <td>{{ $t['keterangan'] }}</td>
                    <td><span class="badge jenis-{{ $t['jenis'] }}">{{ $t['jenis_label'] }}</span></td>
                    <td class="money">{{ $rp($t['jumlah']) }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-transaksi title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL DETAIL TRANSAKSI ============ --}}
<div class="modal" id="modal-transaksi">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Detail Transaksi</h3>
            <button type="button" class="x" data-close aria-label="Tutup"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div><label class="lbl">TANGGAL</label><p class="detail-val" id="t-tanggal">-</p></div>
                <div><label class="lbl">JENIS</label><p><span class="badge" id="t-jenis">-</span></p></div>
            </div>
            <div class="row">
                <div><label class="lbl">KATEGORI</label><p class="detail-val" id="t-kategori">-</p></div>
                <div><label class="lbl">JUMLAH</label><p class="detail-val" id="t-jumlah">-</p></div>
            </div>
            <label class="lbl">CATATAN</label>
            <p class="detail-val" id="t-catatan">-</p>

            <label class="lbl">DICATAT OLEH</label>
            <p class="detail-val">Bendahara</p>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = (s) => document.querySelector(s);
    document.querySelectorAll('[data-transaksi]').forEach(b => b.addEventListener('click', () => {
        const d = JSON.parse(b.closest('tr').dataset.json);
        $('#t-tanggal').textContent  = d.tanggal_fmt;
        $('#t-kategori').textContent = d.kategori;
        $('#t-jumlah').textContent   = 'Rp' + Number(d.jumlah).toLocaleString('id-ID');
        $('#t-catatan').textContent  = d.catatan || '-';
        const j = $('#t-jenis');
        j.textContent = d.jenis_label;
        j.className = 'badge jenis-' + d.jenis;
        $('#modal-transaksi').classList.add('show');
    }));
})();
</script>
@endpush