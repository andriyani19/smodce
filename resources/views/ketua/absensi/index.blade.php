@extends('layouts.ketua')
@section('title', 'Absensi')

@section('content')
<h1 class="page-title">Absensi</h1>

<div class="stats">
    <div class="stat"><small>HADIR</small><strong>{{ $stat['hadir'] }}</strong></div>
    <div class="stat"><small>IZIN</small><strong>{{ $stat['izin'] }}</strong></div>
    <div class="stat"><small>SAKIT</small><strong>{{ $stat['sakit'] }}</strong></div>
    <div class="stat"><small>ALPA</small><strong>{{ $stat['alpa'] }}</strong></div>
</div>

<section class="panel">
    <div class="panel-head"><span>Rekap Absensi</span></div>
    <div class="panel-body">

        <div class="toolbar kt">
            <input type="date" class="date-input" value="{{ $tanggal }}"
                   onchange="if(this.value)location.href='{{ route('ketua.absensi.index') }}?tanggal='+this.value">
            <input type="text" id="search" placeholder="Cari nama anggota">
            <span class="count">[<b id="count">{{ $absensis->count() }}</b>] Anggota</span>
        </div>

        <div class="pertemuan-info">
            <span>
                @if ($pertemuan)
                    <b>{{ $pertemuan->tanggal->translatedFormat('l, d F Y') }}</b>
                    · {{ $pertemuan->jenis === 'rutin' ? 'Pertemuan rutin' : ($pertemuan->kegiatan?->nama_kegiatan ?? 'Kegiatan') }}
                    @if ($pertemuan->keterangan) · {{ $pertemuan->keterangan }} @endif
                @else
                    <b>Belum ada absensi pada tanggal ini</b>
                @endif
            </span>
        </div>

        @if ($harian->count() > 1)
            <div class="recent">
                <small>Pertemuan di tanggal ini:</small>
                @foreach ($harian as $p)
                    <a href="{{ route('ketua.absensi.index', ['p' => $p->id]) }}"
                       class="recent-chip {{ $pertemuan && $pertemuan->id === $p->id ? 'on' : '' }}">
                        {{ $p->jenis === 'rutin' ? 'Rutin' : ($p->kegiatan?->nama_kegiatan ?? 'Kegiatan') }}
                    </a>
                @endforeach
            </div>
        @endif

        @if ($terakhir->isNotEmpty())
            <div class="recent">
                <small>Pertemuan terakhir:</small>
                @foreach ($terakhir as $p)
                    <a href="{{ route('ketua.absensi.index', ['p' => $p->id]) }}"
                       class="recent-chip {{ $pertemuan && $pertemuan->id === $p->id ? 'on' : '' }}">
                        {{ $p->tanggal->translatedFormat('D, d M') }}
                    </a>
                @endforeach
            </div>
        @endif

        <table class="table">
            <thead>
                <tr><th>NAMA</th><th>STATUS</th><th>CATATAN</th></tr>
            </thead>
            <tbody id="tbody">
            @forelse ($absensis as $a)
                <tr data-search="{{ mb_strtolower($a->anggota->nama_panggung . ' ' . $a->anggota->nama_lengkap) }}">
                    <td><b>{{ $a->anggota->nama_panggung }}</b><br><small>{{ $a->anggota->nama_lengkap }}</small></td>
                    <td><span class="chip c-{{ $a->status }}">{{ \App\Models\Absensi::STATUS[$a->status] ?? $a->status }}</span></td>
                    <td>{{ $a->catatan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Belum ada data absensi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection