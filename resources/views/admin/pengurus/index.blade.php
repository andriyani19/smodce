@extends('layouts.admin')
@section('title', 'Data Pengurus')

@section('content')
@php
    $errTambah = fn ($f) => old('_form') === 'tambah' ? $errors->first($f) : null;
    $errEdit   = fn ($f) => old('_form') === 'edit'   ? $errors->first($f) : null;
@endphp

<h1 class="page-title underline">Data Pengurus</h1>

<section class="panel">
    <div class="panel-head">
        <span>Data Pengurus</span>
        <button type="button" class="btn-pink" data-open="modal-tambah">+ Tambah Pengurus</button>
    </div>
    <div class="panel-body">
        <div class="toolbar">
            <input type="text" id="search" placeholder="Cari nama pengurus">
            <span>[<b id="count">{{ $penguruses->count() }}</b>] Pengurus</span>
        </div>

        <table class="table">
            <thead>
                <tr><th>FOTO</th><th>NAMA LENGKAP</th><th>ROLE</th><th>GMAIL</th><th class="center">AKSI</th></tr>
            </thead>
            <tbody id="tbody">
            @forelse ($penguruses as $p)
                <tr data-search="{{ strtolower($p->name . ' ' . $p->email . ' ' . $p->role_label) }}">
                    <td>
                        @if ($p->foto_url)
                            <img src="{{ $p->foto_url }}" class="thumb" alt="">
                        @else
                            <span class="thumb ph">{{ strtoupper(substr($p->name, 0, 1)) }}</span>
                        @endif
                    </td>
                    <td>{{ $p->name }}</td>
                    <td><span class="badge role-{{ $p->role }}">{{ $p->role_label }}</span></td>
                    <td>{{ $p->email }}</td>
                    <td class="center aksi">
                        <button type="button" class="icon-btn edit" data-edit
                            data-id="{{ $p->id }}"
                            data-name="{{ $p->name }}"
                            data-role="{{ $p->role }}"
                            data-email="{{ $p->email }}"
                            data-foto="{{ $p->foto_url }}"
                            data-update-url="{{ route('admin.pengurus.update', $p) }}"
                            title="Edit">
                            <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                        </button>
                        <form method="POST" action="{{ route('admin.pengurus.destroy', $p) }}"
                              onsubmit="return confirm('Hapus pengurus {{ $p->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="icon-btn del" title="Hapus">
                                <iconify-icon icon="mdi:trash-can-outline"></iconify-icon>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Belum ada data pengurus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Data Pengurus Baru</h3>
            <button type="button" data-close class="x"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('admin.pengurus.store') }}" enctype="multipart/form-data" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            <p class="hint">Foto, nama, dan role akan tampil di halaman publik.</p>

            <label class="lbl">FOTO</label>
            <label class="dropzone">
                <input type="file" name="foto" accept="image/*" hidden>
                <span class="dz-text">[Tarik foto kesini atau pilih file]</span>
                <img class="dz-preview" alt="" hidden>
            </label>
            @if ($errTambah('foto')) <small class="err">{{ $errTambah('foto') }}</small> @endif

            <div class="row">
                <div>
                    <label class="lbl">NAMA LENGKAP</label>
                    <input type="text" name="name" value="{{ old('_form') === 'tambah' ? old('name') : '' }}" placeholder="[Nama lengkap]" required>
                    @if ($errTambah('name')) <small class="err">{{ $errTambah('name') }}</small> @endif
                </div>
                <div>
                    <label class="lbl">ROLE</label>
                    <select name="role" required>
                        @foreach (\App\Models\User::ROLE_LABELS as $val => $label)
                            <option value="{{ $val }}" @selected(old('_form') === 'tambah' && old('role') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($errTambah('role')) <small class="err">{{ $errTambah('role') }}</small> @endif
                </div>
            </div>

            <div class="row">
                <div>
                    <label class="lbl">GMAIL</label>
                    <input type="email" name="email" value="{{ old('_form') === 'tambah' ? old('email') : '' }}" placeholder="[nama@gmail.com]" required>
                    @if ($errTambah('email')) <small class="err">{{ $errTambah('email') }}</small> @endif
                </div>
                <div>
                    <label class="lbl">PASSWORD</label>
                    <input type="password" name="password" placeholder="[Min. 8 karakter]" required>
                    @if ($errTambah('password')) <small class="err">{{ $errTambah('password') }}</small> @endif
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal" id="modal-edit">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Data Pengurus</h3>
            <button type="button" data-close class="x"><iconify-icon icon="mdi:close"></iconify-icon></button>
        </div>
        <form method="POST" action="#" enctype="multipart/form-data" class="modal-body">
            @csrf @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_id" value="">
            <p class="hint">Kosongkan password baru jika tidak ingin mengubahnya.</p>

            <label class="lbl">FOTO</label>
            <label class="dropzone">
                <input type="file" name="foto" accept="image/*" hidden>
                <span class="dz-text">[Tarik foto kesini atau pilih file]</span>
                <img class="dz-preview" alt="" hidden>
            </label>
            @if ($errEdit('foto')) <small class="err">{{ $errEdit('foto') }}</small> @endif

            <div class="row">
                <div>
                    <label class="lbl">NAMA LENGKAP</label>
                    <input type="text" name="name" required>
                    @if ($errEdit('name')) <small class="err">{{ $errEdit('name') }}</small> @endif
                </div>
                <div>
                    <label class="lbl">ROLE</label>
                    <select name="role" required>
                        @foreach (\App\Models\User::ROLE_LABELS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($errEdit('role')) <small class="err">{{ $errEdit('role') }}</small> @endif
                </div>
            </div>

            <label class="lbl">GMAIL</label>
            <input type="email" name="email" required>
            @if ($errEdit('email')) <small class="err">{{ $errEdit('email') }}</small> @endif

            <div class="row">
                <div>
                    <label class="lbl">PASSWORD BARU</label>
                    <input type="password" name="password" placeholder="[Isi jika ingin ganti]">
                    @if ($errEdit('password')) <small class="err">{{ $errEdit('password') }}</small> @endif
                </div>
                <div>
                    <label class="lbl">ULANGI PASSWORD</label>
                    <input type="password" name="password_confirmation" placeholder="[Ulangi password baru]">
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>
<div id="smodce-config" hidden
     data-reopen="{{ $errors->any() ? old('_form') : '' }}"
     data-edit-id="{{ old('_id') }}"
     data-old-name="{{ old('name') }}"
     data-old-role="{{ old('role') }}"
     data-old-email="{{ old('email') }}"></div>
@endsection