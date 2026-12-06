{{-- ============ MODAL TAMBAH ============ --}}
<div class="modal" id="modal-keg-tambah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Data Kegiatan Baru</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('sekretaris.kegiatan.store') }}"
              enctype="multipart/form-data" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            @include('sekretaris.kegiatan._fields', ['form' => 'tambah'])
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL EDIT ============ --}}
<div class="modal" id="modal-keg-edit">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Data Kegiatan</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="#" enctype="multipart/form-data" class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_id" value="">
            @include('sekretaris.kegiatan._fields', ['form' => 'edit'])
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL DETAIL ============ --}}
<div class="modal" id="modal-keg-detail">
    <div class="kcard">
        <div class="kcard-head">Detail Kegiatan</div>
        <div class="kcard-body">
            <div class="kcard-photo">
                <img id="kd-foto" alt="" hidden>
                <span id="kd-foto-ph">foto kegiatan</span>
            </div>

            <h3 id="kd-nama">-</h3>
            <div class="kcard-meta">
                <span class="badge" id="kd-kat">-</span>
                <small id="kd-tgl">-</small>
            </div>
            <p class="kcard-desc" id="kd-desk">-</p>

            <small class="kcard-label">Kehadiran</small>
            <div class="chips">
                <span class="chip c-hadir">Hadir (<b id="kd-hadir">0</b>)</span>
                <span class="chip c-izin">Izin (<b id="kd-izin">0</b>)</span>
                <span class="chip c-sakit">Sakit (<b id="kd-sakit">0</b>)</span>
                <span class="chip c-alpa">Alpa (<b id="kd-alpa">0</b>)</span>
            </div>
        </div>
        <div class="kcard-foot">
            <button type="button" class="btn-outline" data-close>Tutup</button>
            <button type="button" class="btn-pink" id="kd-ubah">Ubah</button>
        </div>
    </div>
</div>

{{-- Dipakai JS untuk membuka kembali modal jika validasi gagal --}}
@if ($errors->any() && old('_form'))
    <div id="k-reopen" hidden
         data-form="{{ old('_form') }}"
         data-id="{{ old('_id') }}"
         data-old="{{ json_encode(old(), JSON_UNESCAPED_UNICODE) }}"></div>
@endif