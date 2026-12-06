@if ($errors->any() && old('_form') === $form)
    <div class="form-errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label class="lbl">FOTO</label>
<label class="dropzone">
    <input type="file" name="foto" accept="image/*" hidden>
    <span class="dz-text">[Tarik foto ke sini atau klik untuk pilih file]</span>
    <img class="dz-preview" alt="" hidden>
</label>

<div class="row">
    <div>
        <label class="lbl">NAMA LENGKAP</label>
        <input type="text" name="nama_lengkap" placeholder="[Nama lengkap]" required>
    </div>
    <div>
        <label class="lbl">NAMA PANGGUNG</label>
        <input type="text" name="nama_panggung" placeholder="[Nama panggung]" required>
    </div>
</div>

<div class="row">
    <div>
        <label class="lbl">TANGGAL LAHIR</label>
        <input type="date" name="tanggal_lahir" required>
    </div>
    <div>
        <label class="lbl">INSTAGRAM</label>
        <input type="text" name="instagram" placeholder="[username]">
    </div>
</div>

<div class="row three">
    <div>
        <label class="lbl">ROLE MODEL 1</label>
        <input type="text" name="role_model_1" placeholder="[Role model 1]">
    </div>
    <div>
        <label class="lbl">ROLE MODEL 2</label>
        <input type="text" name="role_model_2" placeholder="[Role model 2]">
    </div>
    <div>
        <label class="lbl">EMOJI</label>
        <input type="text" name="emoji" placeholder="💃" maxlength="16">
    </div>
</div>

<label class="lbl">QUOTES</label>
<textarea name="quotes" rows="2" maxlength="255" placeholder="[Quotes favorit]"></textarea>