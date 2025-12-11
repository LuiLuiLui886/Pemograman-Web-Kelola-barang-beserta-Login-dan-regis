<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Sistem Manajemen Produk</title>
    <style>
        /* Menggunakan Style yang SAMA dengan Register agar konsisten */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 50%, #e8e8e8 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px; /* Sedikit lebih kecil dari register */
        }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: #ffc107; font-size: 28px; margin-bottom: 10px; font-weight: 600; }
        .header p { color: #999; font-size: 14px; }
        .form-group { margin-bottom: 22px; }
        label { display: block; color: #333; font-weight: 500; margin-bottom: 8px; font-size: 14px; }
        input {
            width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0;
            border-radius: 8px; font-size: 15px; transition: all 0.3s ease;
        }
        input:focus { outline: none; border-color: #ffc107; box-shadow: 0 0 10px rgba(255, 193, 7, 0.2); }
        button {
            width: 100%; padding: 14px; background: linear-gradient(90deg, #ffc107, #ffb300);
            color: #333; border: none; border-radius: 8px; font-weight: 600; font-size: 16px;
            cursor: pointer; margin-top: 10px; transition: all 0.3s ease;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4); }
        .register-link { text-align: center; margin-top: 25px; color: #666; font-size: 14px; }
        .register-link a { color: #ffc107; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .register-link a:hover { color: #ffb300; }

        /* Alert Styles */
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            <h1>Selamat Datang</h1>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>
    </div>

</body>
</html>
