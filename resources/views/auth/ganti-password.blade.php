<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti Password – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sekretaris/sekretaris.css') }}">
    <style>.center-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.center-page .modal-box{width:min(460px,100%)}</style>
</head>
<body>
<div class="center-page">
    <div class="modal-box">
        <div class="modal-head"><h3>Ganti Password</h3></div>
        <form method="POST" action="{{ route('password.ganti.simpan') }}" class="modal-body">
            @csrf
            <p class="hint">Ini login pertama Anda. Demi keamanan, buat password baru terlebih dahulu.</p>

            @if ($errors->any())
                <div class="form-errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <label class="lbl">PASSWORD BARU</label>
            <input type="password" name="password" required style="width:100%;padding:9px 12px;border:1.5px solid var(--navy);border-radius:8px;font:inherit;font-size:12px">

            <label class="lbl">ULANGI PASSWORD</label>
            <input type="password" name="password_confirmation" required style="width:100%;padding:9px 12px;border:1.5px solid var(--navy);border-radius:8px;font:inherit;font-size:12px">

            <div class="modal-actions">
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>