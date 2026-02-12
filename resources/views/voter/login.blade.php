<!DOCTYPE html>
<html>
<head>
    <title>Login Pemilih - E-Voting</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f7f6; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 0.8em; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="text-align: center;">E-Voting</h2>
        <p style="text-align: center; font-size: 0.9em; color: #666;">Masukkan NIM dan Token Anda</p>

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form action="{{ route('voter.login.post') }}" method="POST">
            @csrf
            <input type="text" name="nim" placeholder="Masukkan NIM" required>
            <input type="text" name="token" placeholder="Masukkan Token" required>
            <button type="submit">Masuk ke Surat Suara</button>
        </form>
        @if(session('error'))
    <div style="color: white; background: red; padding: 10px; margin-bottom: 10px;">
        {{ session('error') }}
    </div>
@endif
    </div>
</body>
</html>