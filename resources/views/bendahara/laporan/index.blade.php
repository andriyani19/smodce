@extends('layouts.bendahara')
@section('title', 'Laporan Keuangan')

@section('content')
@php $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp' . number_format(abs($n), 0, ',', '.'); @endphp

<h1 class="page-title">Laporan Keuangan</h1>

<div class="stats">
    <div class="stat"><small>PEMASUKAN BULAN INI</small><strong>{{ $rp($pemasukanBulanIni) }}</strong></div>
    <div class="stat"><small>PENGELUARAN BULAN INI</small><strong>{{ $rp($pengeluaranBulanIni) }}</strong></div>
    <div class="stat"><small>SALDO KAS</small><strong>{{ $rp($saldo) }}</strong></div>
</div>

<section class="panel">
    <div class="panel-head">
        <span>Rekap Bulanan</span>
        <a href="{{ route('bendahara.laporan.download', array_filter(['bulan' => $bulan])) }}" class="btn-pink">
            Download Laporan
        </a>
    </div>
    <div class="panel-body">
        <form method="GET" action="{{ route('bendahara.laporan.index') }}" class="toolbar kt">
            <select name="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach ($bulanList as $ym => $label)
                    <option value="{{ $ym }}" @selected($bulan === $ym)>{{ $label }}</option>
                @endforeach
            </select>
            <span class="count">[<b>{{ $rekap->count() }}</b>] Bulan</span>
        </form>

        <table class="table">
            <thead>
                <tr><th>BULAN</th><th>PEMASUKAN</th><th>PENGELUARAN</th><th>SALDO</th></tr>
            </thead>
            <tbody>
            @forelse ($rekap as $r)
                <tr>
                    <td><b>{{ $r['label'] }}</b></td>
                    <td class="money">{{ $rp($r['pemasukan']) }}</td>
                    <td class="money">{{ $rp($r['pengeluaran']) }}</td>
                    <td class="money {{ $r['saldo'] < 0 ? 'minus' : '' }}">{{ $rp($r['saldo']) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data keuangan.</td></tr>
            @endforelse
            </tbody>
        </table>
        <p class="hint" style="margin-top:10px">Saldo adalah sisa kas di akhir bulan tersebut.</p>
    </div>
</section>
@endsection