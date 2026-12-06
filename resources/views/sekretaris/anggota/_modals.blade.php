{{-- ============ MODAL TAMBAH ============ --}}
<div class="modal" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Data Anggota Baru</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('sekretaris.anggota.store') }}"
              enctype="multipart/form-data" class="modal-body">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            <p class="hint">Isi data anggota baru dengan lengkap.</p>
            @include('sekretaris.anggota._fields', ['form' => 'tambah'])
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL EDIT ============ --}}
<div class="modal" id="modal-edit">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Data Anggota</h3>
            <button type="button" class="x" data-close aria-label="Tutup">
                <iconify-icon icon="mdi:close"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="#" enctype="multipart/form-data" class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_id" value="">
            <p class="hint">Ubah data yang perlu diperbarui. Kosongkan foto jika tidak diganti.</p>
            @include('sekretaris.anggota._fields', ['form' => 'edit'])
            <div class="modal-actions">
                <button type="button" class="btn-outline" data-close>Batal</button>
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ MODAL DETAIL (KARTU ANGGOTA) ============ --}}
<div class="modal" id="modal-detail">
    <div class="idcard">
        <div class="idcard-head">
            <span>Kartu Anggota</span>
            <span>SMANIC</span>
        </div>
        <div class="idcard-body">
            <div class="idcard-photo">
                <img id="d-foto" alt="" hidden>
                <span id="d-foto-ph">foto</span>
            </div>
            <div class="idcard-info">
                <small>NAMA PANGGUNG</small>
                <h3 id="d-panggung">-</h3>

                <small>NAMA LENGKAP</small>
                <p id="d-lengkap">-</p>

                <div class="idcard-two">
                    <div>
                        <small>TANGGAL LAHIR</small>
                        <p id="d-lahir">-</p>
                    </div>
                    <div>
                        <small>ROLE MODEL</small>
                        <p id="d-role">-</p>
                    </div>
                </div>

                <small>QUOTES</small>
                <p id="d-quotes" class="quote">-</p>

                <small>INSTAGRAM</small>
                <p id="d-ig">-</p>
            </div>
            <div class="idcard-emoji" id="d-emoji">✨</div>
        </div>
        <div class="idcard-foot">
            <div class="barcode-wrap">
                <svg class="barcode-svg" id="d-barcode"></svg>
                <small id="d-kode">SMD-0000</small>
            </div>
            <div class="idcard-actions">
                <button type="button" class="btn-outline" data-close>Tutup</button>
                <button type="button" class="btn-pink" id="d-ubah">Ubah</button>
            </div>
        </div>
    </div>
</div>

{{-- Dipakai JS untuk membuka kembali modal jika validasi gagal --}}
@if ($errors->any() && old('_form'))
    <div id="reopen" hidden
         data-form="{{ old('_form') }}"
         data-id="{{ old('_id') }}"
         data-old="{{ json_encode(old(), JSON_UNESCAPED_UNICODE) }}"></div>
@endif