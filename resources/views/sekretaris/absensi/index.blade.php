@extends('layouts.sekretaris')
@section('title', 'Absensi')

@section('content')
<h1 class="page-title">Absensi</h1>

<section class="panel">
    <div class="panel-head">
        <span>Absensi {{ $jenis === 'rutin' ? 'Pertemuan' : 'Kegiatan' }}</span>
        @if ($jenis === 'rutin' || $kegiatan)
            <button type="submit" form="absensi-form" class="btn-pink">Simpan Absensi</button>
        @endif
    </div>
    <div class="panel-body">

        <div class="tabs">
            <a href="{{ route('sekretaris.absensi.index', ['jenis' => 'rutin']) }}"
               class="tab {{ $jenis === 'rutin' ? 'on' : '' }}">Pertemuan</a>
            <a href="{{ route('sekretaris.absensi.index', ['jenis' => 'kegiatan']) }}"
               class="tab {{ $jenis === 'kegiatan' ? 'on' : '' }}">Kegiatan</a>
        </div>

        @if ($jenis === 'kegiatan' && $kegiatans->isEmpty())
            <p class="center empty-note">Belum ada kegiatan yang tanggalnya sudah tiba. Tambahkan di menu Manajemen Kegiatan.</p>
        @else
            <div class="toolbar kt">
                @if ($jenis === 'rutin')
                    <input type="date" id="a-tanggal" value="{{ $tanggal }}" max="{{ today()->toDateString() }}"
                           data-url="{{ route('sekretaris.absensi.index') }}" class="date-input">
                @else
                    <select id="a-kegiatan" data-url="{{ route('sekretaris.absensi.index') }}">
                        @foreach ($kegiatans as $k)
                            <option value="{{ $k->id }}" @selected($kegiatan && $kegiatan->id === $k->id)>
                                {{ $k->tanggal->translatedFormat('d M Y') }} – {{ $k->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                @endif
                <input type="text" id="a-search" placeholder="Cari nama anggota">
                <span class="count">[<b id="a-count">{{ $anggotas->count() }}</b>] Anggota</span>
            </div>

            <div class="pertemuan-info">
                <span>
                    <b>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</b>
                    @if ($jenis === 'kegiatan' && $kegiatan)
                        · {{ $kegiatan->nama_kegiatan }}
                    @endif
                    @if ($pertemuan)
                        <em class="tag-ok">Sudah tercatat</em>
                    @else
                        <em class="tag-new">Belum diabsen, dibuat saat disimpan</em>
                    @endif
                </span>
                @if ($jenis === 'rutin')
                    <span>Pertemuan minggu ini: <b>{{ $mingguIni }}</b></span>
                @else
                    <span>Peserta kegiatan: <b>{{ $anggotas->count() }}</b> anggota</span>
                @endif
            </div>

            @if ($jenis === 'rutin' && $terakhir->isNotEmpty())
                <div class="recent">
                    <small>Pertemuan terakhir:</small>
                    @foreach ($terakhir as $p)
                        <a href="{{ route('sekretaris.absensi.index', ['jenis' => 'rutin', 'tanggal' => $p->tanggal->toDateString()]) }}"
                           class="recent-chip {{ $p->tanggal->toDateString() === $tanggal ? 'on' : '' }}">
                            {{ $p->tanggal->translatedFormat('D, d M') }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($errors->any())
                <div class="form-errors" style="margin-bottom:10px">
                    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('sekretaris.absensi.store') }}" id="absensi-form">
                @csrf
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                @if ($jenis === 'rutin')
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                @else
                    <input type="hidden" name="kegiatan_id" value="{{ $kegiatan?->id }}">
                @endif

                <label class="lbl">KETERANGAN (OPSIONAL)</label>
                <input type="text" name="keterangan" class="catatan wide" maxlength="150"
                       value="{{ old('keterangan', $pertemuan?->keterangan) }}"
                       placeholder="Mis. Latihan koreo lagu baru">

                <table class="table" style="margin-top:12px">
                    <thead>
                        <tr><th>NAMA</th><th>STATUS</th><th>CATATAN</th></tr>
                    </thead>
                    <tbody id="a-tbody">
                    @forelse ($anggotas as $a)
                        @php $row = $absensi->get($a->id); @endphp
                        <tr data-search="{{ mb_strtolower($a->nama_panggung . ' ' . $a->nama_lengkap) }}">
                            <td>
                                <b>{{ $a->nama_panggung }}</b><br>
                                <small>{{ $a->nama_lengkap }}</small>
                            </td>
                            <td>
                                <div class="status-group">
                                    @foreach (\App\Models\Absensi::STATUS as $val => $label)
                                        <label class="st st-{{ $val }}">
                                            <input type="radio" name="status[{{ $a->id }}]" value="{{ $val }}"
                                                   @checked(old("status.{$a->id}", $row?->status) === $val)>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <input type="text" class="catatan" name="catatan[{{ $a->id }}]"
                                       value="{{ old("catatan.{$a->id}", $row?->catatan) }}"
                                       maxlength="150" placeholder="Catatan (opsional)">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="center">Belum ada data anggota.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </form>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/sekretaris/absensi.js') }}"></script>
@endpush