<?php
namespace App\Http\Controllers;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $purchases = Purchase::with(['product','supplier'])->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $products  = Product::all();
        $suppliers = Supplier::all();
        return view('purchases.create', compact('products','suppliers'));
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity'    => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
            'note'        => 'nullable|string',
        ]);

        $invoice = 'PO-' . strtoupper(uniqid());

        Purchase::create([
            'invoice'     => $invoice,
            'supplier_id' => $request->supplier_id,
            'product_id'  => $request->product_id,
            'quantity'    => $request->quantity,
            'price'       => $request->price,
            'total'       => $request->price * $request->quantity,
            'note'        => $request->note,
        ]);

        Product::findOrFail($request->product_id)->increment('stock', $request->quantity);

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dicatat & stok bertambah!');
    }

    public function show(Purchase $purchase) {}
    public function edit(Purchase $purchase) {}
    public function update(Request $request, Purchase $purchase) {}
    public function destroy(Purchase $purchase) {}
}