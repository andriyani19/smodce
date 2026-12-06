<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pengurus – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
</head>
<body>
<div class="login-page">
    <section class="login-left">
        <div class="brand">
            <h1>SMODCE</h1>
            <p>Smanic Modern Dance</p>
        </div>
        <div class="circle circle-blue"></div>
        <div class="circle circle-pink"></div>
        <span class="lg-b b1"></span><span class="lg-b b2"></span>
        <span class="lg-b b3"></span><span class="lg-b b4"></span>
        <span class="lg-note n1">♪</span><span class="lg-note n2">♫</span><span class="lg-note n3">♬</span>
        <div class="welcome">
            <h2>HALO!</h2>
            <p>Masuk untuk mengelola data pengurus komunitas.</p>
        </div>
    </section>

    <section class="login-right">
        <div class="login-card">
            <div class="login-head">Login Pengurus</div>
            <form method="POST" action="{{ route('login.process') }}" class="login-body">
                @csrf
                <p class="note">Gunakan akun Gmail yang sudah didaftarkan.</p>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required autofocus>

                <label for="password">Password</label>
                <div class="pass-wrap">
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" id="togglePass">Lihat</button>
                </div>

                @error('email') <small class="err">{{ $message }}</small> @enderror

                <button type="submit" class="btn-submit">Masuk</button>
                <a href="{{ route('home') }}" class="back">← Kembali ke beranda</a>
            </form>
        </div>
    </section>
</div>

<script>
    const p = document.getElementById('password'), t = document.getElementById('togglePass');
    t.addEventListener('click', () => {
        const show = p.type === 'password';
        p.type = show ? 'text' : 'password';
        t.textContent = show ? 'Sembunyi' : 'Lihat';
    });
</script>
</body>
</html>