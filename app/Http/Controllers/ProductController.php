<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. TAMPILKAN DAFTAR PRODUK
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    // 2. BUKA HALAMAN TAMBAH
    public function create()
    {
        return view('products.create');
    }

    // 3. SIMPAN DATA BARU
    public function store(Request $request)
    {
        // Validasi input dari form create.blade.php
        $request->validate([
            'name'        => 'required',
            'toko'        => 'required',         // Wajib diisi
            'price'       => 'required|numeric',
            'stok'        => 'required|integer', // Wajib angka
            'description' => 'required'
        ]);

        // Simpan ke Database
        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan');
    }

    // 4. BUKA HALAMAN EDIT
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, Product $product)
    {
        // Validasi input dari form edit.blade.php
        $request->validate([
            'name'        => 'required',
            'toko'        => 'required',
            'price'       => 'required|numeric',
            'stok'        => 'required|integer',
            'description' => 'required'
        ]);

        // Update Database
        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui');
    }

    // 6. HAPUS DATA
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus');
    }

    // --- FITUR REPORT (Disiapkan untuk nanti) ---
    public function report()
    {
        // Kita siapkan saja, biar nanti tinggal pasang tombol
        $totalProducts = Product::count();
        $totalStock = Product::sum('stok'); // Pakai 'stok'
        $maxPrice = Product::max('price');

        $products = Product::select('name', 'stok')->orderBy('stok', 'desc')->limit(10)->get();
        $chartLabels = $products->pluck('name');
        $chartData = $products->pluck('stok');

        return view('products.report', compact('totalProducts', 'totalStock', 'maxPrice', 'chartLabels', 'chartData'));
    }
}
