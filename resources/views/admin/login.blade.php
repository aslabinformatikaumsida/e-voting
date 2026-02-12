<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | E-Voting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 15px; margin: auto; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Admin Login</h3>
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    {{-- Name diubah jadi 'username', old() juga merujuk ke 'username' --}}
                    <input type="text" name="username" 
                        class="form-control @error('username') is-invalid @enderror" 
                        value="{{ old('username') }}" required autofocus>
                    
                    {{-- Pesan error sekarang memantau 'username' --}}
                    @error('username') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat Saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </form>
        </div>
    </div>
</div>

</body>
</html> -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pemilih | E-Voting</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/voter-login.css') }}">
</head>
<body>

<div class="hero">
    <div class="hero-right">
        <div class="circle">
            <img src="{{ asset('images/logo-aslab.png') }}" alt="Logo Organisasi">
        </div>
    </div>

    <div class="hero-left">
        <h1>
            E-Voting<br>
            <span class="half-highlight">Laboratory Assistant</span>
        </h1>

        <p>
            Please log in using the NIM and token that have been provided.
        </p>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required autofocus>
            
            <input type="password" name="password" placeholder="Token or Password" required>
            
            <button type="submit">Sign In</button>
        </form>

        {{-- Pesan Error Biasa (Muncul di bawah form jika login salah) --}}
        @if(session('error') && session('error') != 'already_voted')
            <div style="color: #d63939; margin-top: 15px; font-weight: bold; font-size: 0.9rem;">
                {{ session('error') }}
            </div>
        @endif
    </div>
</div>


@if(session('error') == 'already_voted')
<div class="popup-overlay" id="popupError">
    <div class="popup-box">
        <div class="popup-icon">⚠️</div>
        <h2>Akun Sudah Digunakan</h2>
        <p>
            NIM dan token ini <b>sudah pernah digunakan</b> untuk memberikan suara.
            <br><br>
            Demi menjaga keadilan, setiap pemilih hanya dapat melakukan voting <b>satu kali</b>.
        </p>
        <button onclick="closePopup()">Mengerti</button>
    </div>
</div>
@endif

<script>
    function closePopup() {
        document.getElementById('popupError').style.display = 'none';
    }
</script>

</body>
</html>