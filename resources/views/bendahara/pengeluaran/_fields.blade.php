<div class="row">
    <div>
        <label class="lbl">TANGGAL</label>
        <input type="date" name="tanggal" value="{{ today()->toDateString() }}" required>
    </div>
    <div>
        <label class="lbl">KATEGORI</label>
        <select name="kategori" required>
            @foreach (\App\Models\Pengeluaran::KATEGORI as $v => $l)
                <option value="{{ $v }}">{{ $l }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="kat-lain" hidden>
    <label class="lbl">NAMA KATEGORI</label>
    <input type="text" name="kategori_lain" maxlength="50" placeholder="Mis. Konsumsi">
</div>

<label class="lbl">JUMLAH</label>
<input type="number" name="jumlah" min="1" placeholder="Rp [00.000]" required>

<label class="lbl">CATATAN</label>
<textarea name="catatan" rows="3" maxlength="150" placeholder="[Keterangan pengeluaran]"></textarea>