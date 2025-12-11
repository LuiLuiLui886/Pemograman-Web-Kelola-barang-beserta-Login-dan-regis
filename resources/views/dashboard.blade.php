<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef1f6;
            margin: 0; padding: 0; color: #444;
        }
        /* --- NAVBAR --- */
        .header {
            background-color: #ffc107; padding: 20px 40px;
            display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .header h1 { margin: 0; font-size: 24px; color: #222; font-weight: 600; }
        .nav-links a {
            text-decoration: none; color: #222; margin-left: 30px;
            font-weight: 500; font-size: 16px;
        }
        .nav-links a:hover { opacity: 0.7; }

        /* --- AREA UTAMA --- */
        .main-content {
            display: flex; justify-content: center;
            padding-top: 60px; padding-bottom: 60px;
        }
        .card-container {
            background: white; width: 90%; max-width: 1400px;
            padding: 60px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        /* --- BAGIAN SELAMAT DATANG --- */
        .welcome-section { margin-bottom: 50px; }
        .welcome-section h2 {
            color: #ffc107; font-size: 32px; margin-bottom: 15px; margin-top: 0;
        }
        .welcome-section p {
            color: #666; font-size: 18px; line-height: 1.6;
            margin-bottom: 30px; max-width: 800px;
        }
        /* Tombol-tombol atas */
        .action-buttons .btn {
            display: inline-block; padding: 15px 35px; border-radius: 8px;
            text-decoration: none; font-weight: bold; font-size: 16px;
            margin-right: 15px; transition: all 0.3s ease; border: none; cursor: pointer;
        }
        .btn-primary {
            background-color: #ffc107; color: #222;
            box-shadow: 0 4px 6px rgba(255, 193, 7, 0.3);
        }
        .btn-secondary {
            background-color: #6c757d; color: white;
            box-shadow: 0 4px 6px rgba(108, 117, 125, 0.3);
        }
        .btn:hover {
            transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        /* --- GRID KOTAK --- */
        .dashboard-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px;
        }
        .card-link { text-decoration: none; color: inherit; display: block; }
        .stat-card {
            background-color: #ffc107; padding: 50px 30px; border-radius: 15px;
            color: #222; text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer; height: 100%;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
        }
        .stat-card:hover {
            transform: translateY(-10px); box-shadow: 0 15px 30px rgba(255, 193, 7, 0.4);
        }
        .stat-card h3 { font-size: 28px; margin: 0 0 15px 0; font-weight: 700; text-transform: uppercase; }
        .stat-card p { font-size: 16px; margin: 0; opacity: 0.9; line-height: 1.5; }

        /* Responsif */
        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .header { padding: 15px; }
            .card-container { width: 95%; padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Dashboard</h1>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('logout') }}" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="card-container">

            <div class="welcome-section">
                <h2>Selamat Datang</h2>

                <p>Halo, <strong>{{ Auth::user()->nama ?? Auth::user()->name ?? 'User' }}</strong><br>
                Kelola produk Anda dengan efisien dan cepat melalui platform kami.</p>

                <div class="action-buttons">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Kelola Produk</a>

                    <a href="{{ route('logout') }}" class="btn btn-secondary" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 40px 0;">

            <div class="dashboard-grid">

                <a href="{{ route('products.index') }}" class="card-link">
                    <div class="stat-card">
                        <h3>Manajemen</h3>
                        <p>Kelola inventory produk Anda dengan mudah</p>
                    </div>
                </a>

                <a href="{{ route('products.report') }}" class="card-link">
                    <div class="stat-card">
                        <h3>Laporan</h3>
                        <p>Pantau penjualan dan stok produk secara real-time</p>
                    </div>
                </a>

                <a href="{{ route('products.report') }}" class="card-link">
                    <div class="stat-card">
                        <h3>Analitik</h3>
                        <p>Dapatkan insight untuk mengembangkan bisnis Anda</p>
                    </div>
                </a>

            </div>
        </div>
    </div>

</body>
</html>
