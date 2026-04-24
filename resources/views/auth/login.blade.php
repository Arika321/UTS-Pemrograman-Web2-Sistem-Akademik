<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            color: white;
        }

        .login-card {
            background: rgba(255,255,255,0.08);
            padding: 35px;
            border-radius: 15px;
            width: 380px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 22px;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            margin-bottom: 15px;
            color: #cbd5e1;
        }

        .info {
            font-size: 12px;
            background: rgba(255,255,255,0.05);
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .form-control {
            margin-bottom: 12px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
        }

        .form-control::placeholder {
            color: #ccc;
        }

        .btn-login {
            width: 100%;
            background: #2563eb;
            color: white;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 15px;
            color: #aaa;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="title">🎓 Sistem Akademik</div>
    <div class="subtitle">
        Login untuk mengelola data Jurusan, Mahasiswa & Matakuliah
    </div>

  
    

    <!-- ERROR -->
    @if ($errors->any())
        <div class="alert alert-danger p-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>

        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
            <button type="button" class="btn btn-light" onclick="togglePassword()">👁️</button>
        </div>

        <button class="btn btn-login mt-3">Login</button>
    </form>

    <div class="footer">
        © {{ date('Y') }} Sistem Akademik - Laravel Project
    </div>

</div>

<script>
function togglePassword() {
    let pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>