<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, #ffc107 0%, #ffb300 100%);
            color: #333;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .navbar h2 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .nav-links a:hover {
            background: rgba(0,0,0,0.1);
        }

        .container {
            width: 95%;
            max-width: 1400px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h2 {
            color: #ffc107;
            font-size: 26px;
            font-weight: 600;
        }

        .btn-add {
            background: linear-gradient(90deg, #ffc107, #ffb300);
            color: #333;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background: #f8f9fa;
        }

        table th {
            padding: 15px;
            text-align: left;
            color: #333;
            font-weight: 600;
            border-bottom: 2px solid #ffc107;
            font-size: 14px;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }

        table tbody tr:hover {
            background: #f9f9f9;
        }

        .btn-edit {
            background: linear-gradient(90deg, #ffc107, #ffb300);
            padding: 8px 16px;
            text-decoration: none;
            color: #333;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 13px;
            display: inline-block;
            margin-right: 8px;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
        }

        .btn-delete {
            background: linear-gradient(90deg, #888888, #666666);
            padding: 8px 16px;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 13px;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(100, 100, 100, 0.3);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .empty-message {
            text-align: center;
            padding: 50px 20px;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Daftar Produk</h2>
        <div class="nav-links">
            <a href="/dashboard">Beranda</a>
            <a href="/logout">Keluar</a>
        </div>
    </div>

    <div class="container">
        <div class="header-section">
            <h2>Kelola Produk</h2>
            <a href="{{ route('products.create') }}" class="btn-add">Tambah Produk</a>
        </div>

        @if (count($products) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Toko</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->toko ?? '-' }}</td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>{{ $p->stok ?? '0' }} unit</td>
                    <td>{{ substr($p->description, 0, 40) }}{{ strlen($p->description) > 40 ? '...' : '' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('products.edit', $p->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-message">
            <p>Belum ada produk. Mulai tambahkan produk Anda sekarang.</p>
        </div>
        @endif
    </div>

</body>
</html>
