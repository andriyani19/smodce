@extends('layouts.bendahara')
@section('title', 'Kas Anggota')

@section('content')
@php
    $rp    = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $tarif = \App\Models\Pemasukan::KAS_PER_PERTEMUAN;
@endphp

<h1 class="page-title">Kas Anggota</h1>

@if ($errors->any())
    <div class="form-errors" style="margin-bottom:10px">
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel">
    <div class="panel-head">
        <span>Kas Anggota</span>
        <button type="button" class="btn-pink" data-open="modal-catat">+ Catat Pembayaran</button>
    </div>
    <div class="panel-body">

        <div class="toolbar kt">
            <input type="date" id="k-tanggal" class="date-input" value="{{ $tanggal }}"
                   data-url="{{ route('bendahara.kas.index') }}">
            <input type="text" id="k-search" placeholder="Cari nama anggota">
            <span class="count">[<b>{{ $belumCount }}</b>] Belum Bayar</span>
        </div>

        <div class="pertemuan-info">
            <span>
                @if ($pertemuan)
                    <b>{{ $pertemuan->tanggal->translatedFormat('l, d F Y') }}</b>
                    @if ($pertemuan->keterangan) · {{ $pertemuan->keterangan }} @endif
                @else
                    <b>Tidak ada pertemuan rutin pada tanggal ini</b>
                @endif
            </span>
            <span>Kas per pertemuan: <b>{{ $rp($tarif) }}</b></span>
        </div>

        @if ($terakhir->isNotEmpty())
            <div class="recent">
                <small>Pertemuan terakhir:</small>
                @foreach ($terakhir as $p)
                    <a href="{{ route('bendahara.kas.index', ['tanggal' => $p->tanggal->toDateString()]) }}"
                       class="recent-chip {{ $p->tanggal->toDateString() === $tanggal ? 'on' : '' }}">
                        {{ $p->tanggal->translatedFormat('D, d M') }}
                    </a>
                @endforeach
            </div>
        @endif

        <table class="table">
            <thead>
                <tr><th>NAMA</th><th>PERTEMUAN INI</th><th>TUNGGAKAN</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="k-tbody">
            @forelse ($anggotas as $a)
                @php $bayar = $a->pembayaran_ini; @endphp
                <tr data-search="{{ mb_strtolower($a->nama_panggung . ' ' . $a->nama_lengkap) }}">
                    <td><b>{{ $a->nama_panggung }}</b><br><small>{{ $a->nama_lengkap }}</small></td>
                    <td>
                        @if (! $pertemuan)
                            <span class="muted">-</span>
                        @elseif ($bayar)
                            <span class="badge kas-lunas">Lunas</span>
                        @else
                            <span class="badge kas-belum">Belum</span>
                        @endif
                    </td>
                    <td class="money">{{ $rp($a->total_tunggakan) }}</td>
                    <td class="center">
                        <div class="aksi kas-aksi">
                            @if ($a->belum_bayar > 0)
                                <button type="button" class="btn-outline btn-sm" data-tunggak
                                        data-anggota="{{ $a->id }}">Bayar Tunggakan</button>
                            @endif

                            @if ($pertemuan && ! $bayar)
                                <form method="POST" action="{{ route('bendahara.kas.lunas') }}"
                                      onsubmit="return confirm('Tandai {{ addslashes($a->nama_panggung) }} lunas untuk pertemuan ini?')">
                                    @csrf
                                    <input type="hidden" name="anggota_id" value="{{ $a->id }}">
                                    <input type="hidden" name="pertemuan_id" value="{{ $pertemuan->id }}">
                                    <button type="submit" class="btn-pink btn-sm">Tandai Lunas</button>
                                </form>
                            @endif

                            @if ($pertemuan)
                                @if ($bayar)
                                    <button type="button" class="icon-btn edit" data-kas-edit data-status="lunas"
                                            title="Ubah pembayaran"
                                            data-nama="{{ $a->nama_panggung }}"
                                            data-label="{{ $pertemuan->tanggal->translatedFormat('d M Y') }}"
                                            data-update-url="{{ route('bendahara.kas.update', $bayar) }}"
                                            data-batal-url="{{ route('bendahara.kas.destroy', $bayar) }}"
                                            data-tanggal="{{ $bayar->pemasukan?->tanggal?->format('Y-m-d') }}"
                                            data-catatan="{{ $bayar->pemasukan?->catatan }}">
                                        <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                                    </button>
                                @else
                                    <button type="button" class="icon-btn edit" data-kas-edit data-status="belum"
                                            title="Catat pembayaran"
                                            data-anggota="{{ $a->id }}" data-pertemuan="{{ $pertemuan->id }}">
                                        <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                                    </button>
                                @endif
                            @endif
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

{{-- ============ MODAL CATAT PEMBAYARAN ============ --}}
<div class="modal" id="modal-catat">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Kas Anggota</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('bendahara.kas.store') }}" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="catat">
            <p class="hint">Anggota boleh membayar tunggakan beberapa pertemuan sekaligus.</p>

            <div class="row">
                <div>
                    <label class="lbl">NAMA ANGGOTA</label>
                    <select name="anggota_id" id="c-anggota" required>
                        <option value="">Pilih anggota</option>
                        @foreach ($anggotas->where('belum_bayar', '>', 0) as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_panggung }} – {{ $a->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="lbl">TANGGAL BAYAR</label>
                    <input type="date" name="tanggal" value="{{ today()->toDateString() }}" required>
                </div>
            </div>

            <label class="lbl">PERTEMUAN YANG DIBAYAR</label>
            <div class="peserta-box">
                <div class="peserta-tools">
                    <button type="button" id="c-all">Pilih semua</button>
                    <button type="button" id="c-none">Kosongkan</button>
                    <small id="c-info">Pilih anggota dulu</small>
                </div>
                <div class="peserta-list" id="c-list"></div>
            </div>

            <label class="lbl">JUMLAH</label>
            <input type="text" id="c-total" value="Rp0" readonly>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL TUNGGAKAN ============ --}}
<div class="modal" id="modal-tunggakan">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Tunggakan Kas Anggota</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('bendahara.kas.tunggakan') }}" class="modal-body" id="form-tunggakan">
            @csrf
            <input type="hidden" name="_form" value="tunggakan">
            <p class="hint">Anggota boleh membayar tunggakan beberapa pertemuan sekaligus.</p>

            <div class="row">
                <div>
                    <label class="lbl">NAMA ANGGOTA</label>
                    <select name="anggota_id" id="t-anggota" required>
                        <option value="">Pilih anggota</option>
                        @foreach ($anggotas->where('belum_bayar', '>', 0) as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_panggung }} – {{ $a->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="lbl">TANGGAL BAYAR</label>
                    <input type="date" name="tanggal" value="{{ today()->toDateString() }}" required>
                </div>
            </div>

            <div class="row">
                <label class="lbl">PERTEMUAN YANG BELUM DIBAYAR</label>
                <label class="lbl">TOTAL TUNGGAKAN</label>
            </div>
            <div class="info-box">
                <span id="t-belum">0 Pertemuan</span>
                <span id="t-total">Rp0</span>
            </div>

            <div class="row">
                <div>
                    <label class="lbl">JUMLAH (kelipatan {{ $rp($tarif) }})</label>
                    <input type="number" name="jumlah" id="t-jumlah" min="{{ $tarif }}" step="{{ $tarif }}"
                           placeholder="Rp [00.000]" required>
                </div>
                <div>
                    <label class="lbl">KETERANGAN (Opsional)</label>
                    <input type="text" name="keterangan" maxlength="150" placeholder="Pembayaran tunggakan bulan ini...">
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL UBAH PEMBAYARAN ============ --}}
<div class="modal" id="modal-ubah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Ubah Pembayaran Kas</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="#" class="modal-body" id="form-ubah">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="ubah">
            <p class="hint"><b id="u-info"></b></p>
            <p class="hint">Perubahan berlaku untuk seluruh pertemuan dalam transaksi pembayaran yang sama.</p>

            <div class="row">
                <div>
                    <label class="lbl">TANGGAL BAYAR</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div>
                    <label class="lbl">KETERANGAN</label>
                    <input type="text" name="keterangan" maxlength="150">
                </div>
            </div>

            <div class="modal-actions">
                <button type="submit" form="form-batal" class="btn-outline btn-left"
                        onclick="return confirm('Batalkan status lunas? Pertemuan ini kembali menjadi tunggakan.')">
                    Batalkan Lunas
                </button>
                <button type="button" class="btn-outline" data-close>Tutup</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

<form method="POST" action="#" id="form-batal" hidden>
    @csrf
    @method('DELETE')
</form>

{{-- data untuk JavaScript --}}
<div id="kas-data" hidden
     data-tarif="{{ $tarif }}"
     data-json="{{ json_encode($kasData, JSON_UNESCAPED_UNICODE) }}"></div>

@if ($errors->any() && old('_form'))
    <div id="kas-reopen" hidden
         data-form="{{ old('_form') }}"
         data-old="{{ json_encode(old(), JSON_UNESCAPED_UNICODE) }}"></div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/bendahara/kas.js') }}"></script>
@endpush