@extends('layouts.ketua')
@section('title', 'Laporan')

@section('content')
<h1 class="page-title">Laporan</h1>

<section class="panel">
    <div class="panel-head"><span>Laporan</span></div>
    <div class="panel-body">
        <form method="GET" action="{{ route('ketua.laporan.index') }}" class="toolbar kt">
            <select name="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach ($bulanList as $ym => $label)
                    <option value="{{ $ym }}" @selected($bulan === $ym)>{{ $label }}</option>
                @endforeach
            </select>
        </form>

        <table class="table">
            <thead>
                <tr><th>LAPORAN</th><th>PERIODE</th><th>DIKELOLA OLEH</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody>
            @foreach ($laporans as $jenis => $l)
                <tr>
                    <td><b>{{ $l['nama'] }}</b></td>
                    <td>{{ $periode }}</td>
                    <td>{{ $l['oleh'] }}</td>
                    <td class="center">
                        <a class="btn-outline btn-sm"
                           href="{{ route('ketua.laporan.download', array_filter(['jenis' => $jenis, 'bulan' => $bulan])) }}">
                            Unduh
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="hint" style="margin-top:10px">File berformat CSV dan bisa dibuka di Excel.</p>
    </div>
</section>
@endsection