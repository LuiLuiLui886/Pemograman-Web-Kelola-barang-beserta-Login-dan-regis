<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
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
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        h2 {
            color: #ffc107;
            font-size: 24px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #ffc107;
            box-shadow: 0 0 10px rgba(255, 193, 7, 0.2);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        button {
            flex: 1;
            padding: 12px;
            background: linear-gradient(90deg, #ffc107, #ffb300);
            color: #333;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #888888;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .back-btn:hover {
            background: #666666;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Edit Produk</h2>
        <div class="nav-links">
            <a href="/products">Kembali</a>
            <a href="/logout">Keluar</a>
        </div>
    </div>

    <div class="container">
        <h2>Edit Produk</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input type="text" id="name" name="name" value="{{ $product->name }}" required>
            </div>

            <div class="form-group">
                <label for="toko">Toko</label>
                <input type="text" id="toko" name="toko" value="{{ $product->toko }}" required>
            </div>

            <div class="form-group">
                <label for="price">Harga Produk (Rp)</label>
                <input type="number" id="price" name="price" value="{{ $product->price }}" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" value="{{ $product->stok }}" required>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Produk</label>
                <textarea id="description" name="description" rows="5" required>{{ $product->description }}</textarea>
            </div>

            <div class="button-group">
                <button type="submit">Perbarui Produk</button>
            </div>
        </form>

        <a href="{{ route('products.index') }}" class="back-btn">Kembali ke Daftar</a>
    </div>

</body>
</html>
