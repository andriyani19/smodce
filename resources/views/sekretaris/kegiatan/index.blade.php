@extends('layouts.sekretaris')
@section('title', 'Manajemen Kegiatan')

@section('content')
<h1 class="page-title">Manajemen Kegiatan</h1>

<section class="panel">
    <div class="panel-head">
        <span>Data Kegiatan</span>
        <button type="button" class="btn-pink" data-open="modal-keg-tambah">+ Tambah Kegiatan</button>
    </div>
    <div class="panel-body">
        <div class="toolbar kt">
            <select id="k-filter">
                <option value="">Kategori</option>
                @foreach (\App\Models\Kegiatan::KATEGORI as $val => $label)
                    <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" id="k-search" placeholder="Cari nama kegiatan">
            <span class="count">[<b id="k-count">{{ $kegiatans->count() }}</b>] Kegiatan</span>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>NAMA KEGIATAN</th>
                    <th>KATEGORI</th>
                    <th>TANGGAL</th>
                    <th class="center">AKSI</th>
                </tr>
            </thead>
            <tbody id="k-tbody">
            @forelse ($kegiatans as $k)
                <tr data-search="{{ mb_strtolower($k->nama_kegiatan . ' ' . $k->kategori_label) }}"
                    data-kategori="{{ $k->kategori }}"
                    data-json="{{ json_encode($k->cardData(), JSON_UNESCAPED_UNICODE) }}"
                    data-update-url="{{ route('sekretaris.kegiatan.update', $k) }}">
                    <td>{{ $k->nama_kegiatan }}</td>
                    <td><span class="badge kat-{{ $k->kategori }}">{{ $k->kategori_label }}</span></td>
                    <td>{{ $k->tanggal->translatedFormat('d F Y') }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-k-detail title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                            <button type="button" class="icon-btn edit" data-k-edit title="Edit">
                                <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                            </button>
                            <form method="POST" action="{{ route('sekretaris.kegiatan.destroy', $k) }}"
                                  onsubmit="return confirm('Hapus kegiatan {{ addslashes($k->nama_kegiatan) }}?')">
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
                <tr><td colspan="4" class="center">Belum ada data kegiatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

@include('sekretaris.kegiatan._modals')
@endsection

@push('scripts')
<script src="{{ asset('js/sekretaris/kegiatan.js') }}"></script>
@endpush