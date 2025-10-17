<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    // Tugas 4 (Pertemuan 5)
    // Route ini akan menangkap parameter {id} dari URL
    public function cekProduk($id)
    {
        // Cek apakah parameter ($id) adalah angka genap
        if ($id % 2 == 0) {

            $pesan = "Nilai ini adalah genap";
            $tipeAlert = "success";
        } else {
            // Jika ganjil, siapkan data ini
            $pesan = "Nilai ini adalah ganjil";
            $tipeAlert = "warning";
        }

        // Kirim data ke view 'produk.blade.php'
        return view('produk', [
            'pesan' => $pesan,
            'tipe' => $tipeAlert
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = "Mahasiswa";
        return view('produk', [
            'nama' => $nama,
            'alertMessage' => 'Data produk berhasil dimuat!',
            'alertType' => 'success']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('barang', ['isi_data' => $id]);
    }


    /**
     * Menampilkan daftar semua produk (Read).
     */
    public function dashboardProduct(): View
    {
        $products = Product::latest()->paginate(10); // Mengambil 10 produk terbaru
        return view('master-data.product-master.dashboard-product', compact('products'));
    }

    /**
     * Menampilkan form untuk membuat produk baru (Create).
     */
    public function create(): View
    {
        return view('master-data.product-master.create-product');
    }

    /**
     * Menyimpan produk yang baru dibuat ke dalam database (Create).
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'product_name' => 'required|string|max:255|unique:products',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'producer' => 'required|string|max:255',
        ]);

        // Membuat produk baru
        Product::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit produk (Update).
     */
    public function edit(Product $product): View
    {
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     * Memperbarui data produk di dalam database (Update).
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'producer' => 'required|string|max:255',
        ]);

        // Update data produk
        $product->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk dari database (Delete).
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Hapus produk
        $product->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }


}
