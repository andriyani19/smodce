@if ($errors->any() && old('_form') === $form)
    <div class="form-errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label class="lbl">NAMA KEGIATAN</label>
<input type="text" name="nama_kegiatan" placeholder="[Nama kegiatan]" required>

<div class="row">
    <div>
        <label class="lbl">KATEGORI</label>
        <select name="kategori" required>
            @foreach (\App\Models\Kegiatan::KATEGORI as $val => $label)
                <option value="{{ $val }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="lbl">TANGGAL</label>
        <input type="date" name="tanggal" required>
    </div>
</div>

{{-- Muncul hanya jika kategori = Lainnya --}}
<div class="kat-lain" hidden>
    <label class="lbl">KATEGORI LAINNYA</label>
    <input type="text" name="kategori_lain" maxlength="50" placeholder="[Ketik kategori sendiri, mis. Workshop]">
</div>

<label class="lbl">DESKRIPSI</label>
<textarea name="deskripsi" rows="3" maxlength="1000" placeholder="[Deskripsi singkat kegiatan]"></textarea>

<label class="lbl">PESERTA</label>
<div class="peserta-box">
    <div class="peserta-tools">
        <button type="button" data-peserta-all>Pilih semua</button>
        <button type="button" data-peserta-none>Kosongkan</button>
        <small>Kosong = semua anggota ikut</small>
    </div>
    <div class="peserta-list">
        @forelse ($anggotas as $a)
            <label class="peserta-item">
                <input type="checkbox" name="peserta[]" value="{{ $a->id }}">
                <span>{{ $a->nama_panggung }}</span>
            </label>
        @empty
            <small>Belum ada anggota.</small>
        @endforelse
    </div>
</div>

<label class="lbl">FOTO</label>
<label class="dropzone">
    <input type="file" name="foto" accept="image/*" hidden>
    <span class="dz-text">[Tarik foto ke sini atau klik untuk pilih file]</span>
    <img class="dz-preview" alt="" hidden>
</label>