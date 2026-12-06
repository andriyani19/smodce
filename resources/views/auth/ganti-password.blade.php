<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti Password – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shared/motion.css') }}">
    <style>
        :root{
            --pink-strong:#f4a0be; --blue-bg:#d6e4f7; --blue:#c2d6f5;
            --navy:#2b3a67;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Nunito',sans-serif;background:var(--blue-bg);color:var(--navy)}

        .center-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        /* animasi muncul membal, sama seperti modal di dashboard (keyframes mdIn ada di motion.css) */
        .box{
            background:#fff;border:1.5px solid var(--navy);border-radius:14px;
            width:min(440px,100%);overflow:hidden;
            animation:mdIn .35s cubic-bezier(.2,.9,.3,1.2);
        }

        .box-head{background:var(--blue);padding:10px 18px}
        .box-head h3{font-size:14px;font-weight:800}
        .box-body{padding:16px 20px 20px;display:flex;flex-direction:column;gap:6px}

        .hint{font-size:12px;margin-bottom:4px}
        .warning{background:#fff3c4;border:1px solid #e6cf6e;border-radius:8px;padding:8px 12px;font-size:12px}
        .lbl{font-size:12px;font-weight:800;margin-top:6px;display:block;margin-bottom:3px}
        .box-body input[type=password]{
            width:100%;padding:9px 12px;border:1.5px solid var(--navy);border-radius:8px;
            font:inherit;font-size:12px;background:#fff;color:var(--navy);
        }
        .box-body input[type=password]:focus{outline:2px solid var(--pink-strong);outline-offset:1px}
        .error{display:block;margin-top:3px;font-size:11px;color:#a12a2a}

        .actions{display:flex;justify-content:flex-end;gap:10px;margin-top:12px}
        /* bentuk tombol sama seperti sekretaris.css; animasi hover/klik diatur motion.css */
        .btn-pink{
            background:var(--pink-strong);border:0;padding:7px 16px;border-radius:999px;
            font:inherit;font-weight:800;font-size:12px;cursor:pointer;color:var(--navy);
            text-decoration:none;display:inline-block;
        }
        .btn-outline{
            background:#fff;border:1.5px solid var(--navy);padding:6px 20px;border-radius:999px;
            font:inherit;font-weight:800;font-size:12px;cursor:pointer;color:var(--navy);
            text-decoration:none;display:inline-block;
        }
    </style>
</head>
<body>
<div class="center-page">
    <div class="box">
        <div class="box-head"><h3>Ganti Password</h3></div>

        <form method="POST" action="{{ route('password.ganti.simpan') }}" class="box-body">
            @csrf

            @if (session('warning'))
                <div class="warning">{{ session('warning') }}</div>
            @endif

            @if (auth()->user()->must_change_password)
                <p class="hint">Ini login pertama Anda. Demi keamanan, buat password baru terlebih dahulu.</p>
            @else
                <label class="lbl" for="current_password">PASSWORD SAAT INI</label>
                <input type="password" id="current_password" name="current_password" required>
                @error('current_password') <span class="error">{{ $message }}</span> @enderror
            @endif

            <label class="lbl" for="password">PASSWORD BARU</label>
            <input type="password" id="password" name="password" required minlength="8">
            @error('password') <span class="error">{{ $message }}</span> @enderror

            <label class="lbl" for="password_confirmation">ULANGI PASSWORD</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8">

            <div class="actions">
                @unless (auth()->user()->must_change_password)
                    <a href="{{ auth()->user()->dashboardUrl() }}" class="btn-outline">Batal</a>
                @endunless
                <button type="submit" class="btn-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/shared/motion.js') }}"></script>
</body>
</html>