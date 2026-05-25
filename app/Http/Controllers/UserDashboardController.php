<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('kategori') && $request->kategori !== '') {
            $query->where('category_id', $request->kategori);
        }

        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $barangs = $query->orderBy('created_at', 'desc')->get();
        $kategoris = Category::all();
        $totalProduk = Product::count();
        $stokRendah = Product::where('stock', '<=', 5)->count();
        $transaksiHariIni = StockTransaction::whereDate('created_at', today())->count();

        return view('user.dashboard', compact('barangs', 'kategoris', 'totalProduk', 'stokRendah', 'transaksiHariIni'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        $gambar = $product->image ?? $product->gambar ?? '';
        if (empty($gambar) || !file_exists(public_path('storage/' . $gambar))) {
            $gambar = 'https://picsum.photos/seed/' . $product->id . '/680/280.jpg';
        } else {
            $gambar = asset('storage/' . $gambar);
        }

        $catNama = $product->category->name ?? $product->category->nama_kategori ?? 'Lainnya';

        return response()->json([
            'id'            => $product->id,
            'nama_barang'   => $product->name,
            'deskripsi'     => $product->description ?? $product->deskripsi ?? 'Tidak ada deskripsi.',
            'harga_sewa'    => $product->price ?? $product->harga_sewa ?? 0,
            'stok'          => $product->stock ?? $product->stok ?? 0,
            'gambar'        => $gambar,
            'kategori_nama' => $catNama,
            'created_at'    => $product->created_at?->toIso8601String(),
        ]);
    }
}