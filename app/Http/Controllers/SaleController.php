<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\User;
use App\Notifications\PermintaanMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SaleController extends Controller
{
    // ===== ADMIN =====
    public function index()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $sales = Sale::with(['user', 'product'])->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        return view('sales.show', compact('sale'));
    }

    public function approve(Sale $sale)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $sale->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'Permintaan berhasil disetujui!');
    }

    public function reject(Sale $sale)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $sale->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'Permintaan ditolak.');
    }

    public function ship(Sale $sale)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        if ($sale->status !== 'approved') {
            return redirect()->back()->with('error', 'Permintaan harus disetujui dulu!');
        }
        $sale->product->decrement('stock', $sale->quantity);
        $sale->update([
            'status'     => 'shipped',
            'shipped_at' => Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'Barang berhasil dikirim!');
    }

    public function done(Sale $sale)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $sale->update(['status' => 'done']);
        return redirect()->back()->with('success', 'Selesai!');
    }

    // ===== USER =====
    public function barangIndex()
    {
        $products = Product::with('category')->where('stock', '>', 0)->latest()->paginate(12);
        return view('user.barang.index', compact('products'));
    }

    public function barangShow(Product $product)
    {
        return view('user.barang.show', compact('product'));
    }

    public function permintaanIndex()
    {
        $sales = Sale::with('product')
            ->where('user_id', auth()->id())
            ->latest()->paginate(10);
        return view('user.permintaan.index', compact('sales'));
    }

    public function permintaanCreate()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('user.permintaan.create', compact('products'));
    }

    public function permintaanStore(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'note'       => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi! Tersedia: ' . $product->stock])->withInput();
        }

        $sale = Sale::create([
            'invoice'    => 'REQ-' . strtoupper(uniqid()),
            'user_id'    => auth()->id(),
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'price'      => $product->price,
            'total'      => $product->price * $request->quantity,
            'status'     => 'pending',
            'note'       => $request->note,
        ]);

        // Kirim notifikasi ke semua admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PermintaanMasuk($sale));
        }

        return redirect()->route('permintaan.index')->with('success', 'Permintaan berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function permintaanShow(Sale $sale)
    {
        return view('user.permintaan.show', compact('sale'));
    }
}