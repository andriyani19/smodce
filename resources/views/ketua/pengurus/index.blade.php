@extends('layouts.ketua')
@section('title', 'Manajemen Pengurus')

@section('content')
<h1 class="page-title">Manajemen Pengurus</h1>

@if ($errors->any() && ! old('_form'))
    <div class="form-errors" style="margin-bottom:10px">
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<section class="panel">
    <div class="panel-head">
        <span>Daftar Pengurus</span>
        <button type="button" class="btn-pink" data-open="modal-tambah-pengurus">+ Tambah Pengurus</button>
    </div>
    <div class="panel-body">
        <div class="toolbar">
            <input type="text" id="search" placeholder="Cari nama pengurus">
            <span>[<b id="count">{{ $penguruses->count() }}</b>] Anggota Pengurus</span>
        </div>

        <table class="table">
            <thead>
                <tr><th>NAMA</th><th>JABATAN</th><th>EMAIL</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="tbody">
            @forelse ($penguruses as $p)
                @php
                    $bisa = auth()->user()->role === 'ketua' || $p->role !== 'ketua';
                    $self = $p->id === auth()->id();
                @endphp
                <tr data-search="{{ strtolower($p->name . ' ' . $p->email . ' ' . $p->role_label) }}"
                    data-id="{{ $p->id }}"
                    data-nama="{{ $p->name }}"
                    data-role="{{ $p->role }}"
                    data-jabatan="{{ $p->role_label }}"
                    data-email="{{ $p->email }}"
                    data-status="{{ $p->must_change_password ? 'Belum ganti password' : 'Aktif' }}"
                    data-self="{{ $self ? 1 : 0 }}"
                    data-bisa="{{ $bisa ? 1 : 0 }}"
                    data-update-url="{{ route('ketua.pengurus.update', $p) }}">
                    <td>
                        <b>{{ $p->name }}</b>@if ($self) <small>(Anda)</small>@endif
                    </td>
                    <td><span class="badge role-{{ $p->role }}">{{ $p->role_label }}</span></td>
                    <td>{{ $p->email }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-lihat title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                            @if ($bisa)
                                <button type="button" class="icon-btn edit" data-ubah title="Ubah">
                                    <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                                </button>
                                @unless ($self)
                                    <form method="POST" action="{{ route('ketua.pengurus.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus pengurus {{ addslashes($p->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn del" title="Hapus">
                                            <iconify-icon icon="mdi:trash-can-outline"></iconify-icon>
                                        </button>
                                    </form>
                                @endunless
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data pengurus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ MODAL TAMBAH ============ --}}
<div class="modal" id="modal-tambah-pengurus">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Pengurus Baru</h3>
            <button type="button" class="x" data-close aria-label="Tutup"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('ketua.pengurus.store') }}" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            <p class="hint">Password awal otomatis memakai tanggal lahir (ddmmyyyy), lalu diminta diganti saat login pertama.</p>

            @if (old('_form') === 'tambah' && $errors->any())
                <div class="form-errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <div class="row">
                <div>
                    <label class="lbl">NAMA</label>
                    <select name="anggota_id" required>
                        <option value="">Pilih dari data anggota</option>
                        @foreach ($anggotas as $a)
                            <option value="{{ $a->id }}" @selected(old('_form') === 'tambah' && old('anggota_id') == $a->id)>
                                {{ $a->nama_lengkap }} ({{ $a->nama_panggung }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="lbl">JABATAN</label>
                    <select name="role" required>
                        @foreach ($roleOptions as $v => $l)
                            <option value="{{ $v }}" @selected(old('_form') === 'tambah' && old('role') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label class="lbl">EMAIL</label>
            <input type="email" name="email" placeholder="nama@gmail.com" required
                   value="{{ old('_form') === 'tambah' ? old('email') : '' }}">

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL DETAIL ============ --}}
<div class="modal" id="modal-lihat">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Detail Pengurus</h3>
            <button type="button" class="x" data-close aria-label="Tutup"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div><label class="lbl">NAMA</label><p class="detail-val" id="l-nama">-</p></div>
                <div><label class="lbl">JABATAN</label><p class="detail-val" id="l-jabatan">-</p></div>
            </div>
            <div class="row">
                <div><label class="lbl">EMAIL</label><p class="detail-val" id="l-email">-</p></div>
                <div><label class="lbl">STATUS</label><p><span class="badge" id="l-status">-</span></p></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Tutup</button>
                <button type="button" class="btn-pink" id="l-ubah">Ubah</button>
            </div>
        </div>
    </div>
</div>

{{-- ============ MODAL UBAH ============ --}}
<div class="modal" id="modal-ubah-pengurus">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Ubah Pengurus</h3>
            <button type="button" class="x" data-close aria-label="Tutup"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <form method="POST" action="#" class="modal-body" id="form-ubah-pengurus">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="ubah">
            <input type="hidden" name="_id" value="">
            <p class="hint">Mengubah: <b id="e-nama">-</b></p>

            @if (old('_form') === 'ubah' && $errors->any())
                <div class="form-errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <div class="row">
                <div>
                    <label class="lbl">JABATAN</label>
                    <select name="role" id="e-role">
                        @foreach ($roleOptions as $v => $l)
                            <option value="{{ $v }}">{{ $l }}</option>
                        @endforeach
                    </select>
                    <small class="hint" id="e-self" hidden>Jabatan akun sendiri tidak bisa diubah.</small>
                </div>
                <div>
                    <label class="lbl">EMAIL</label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <label class="check-line">
                <input type="checkbox" name="reset_password" value="1">
                <span>Reset password ke tanggal lahir (diminta ganti saat login berikutnya)</span>
            </label>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="p-reopen" hidden
     data-form="{{ $errors->any() ? old('_form') : '' }}"
     data-id="{{ old('_id') }}"
     data-old="{{ json_encode(old(), JSON_UNESCAPED_UNICODE) }}"></div>
@endsection

@push('scripts')
<script src="{{ asset('js/ketua/pengurus.js') }}"></script>
@endpush