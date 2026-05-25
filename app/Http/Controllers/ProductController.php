<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $products = Product::with(['category','supplier'])->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $categories = Category::all();
        $suppliers  = Supplier::all();
        return view('products.create', compact('categories','suppliers'));
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $request->validate([
            'code'        => 'required|unique:products,code',
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string',
        ]);
        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $transactions = $product->transactions()->latest()->paginate(10);
        return view('products.show', compact('product','transactions'));
    }

    public function edit(Product $product)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $categories = Category::all();
        $suppliers  = Supplier::all();
        return view('products.edit', compact('product','categories','suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $request->validate([
            'code'        => 'required|unique:products,code,'.$product->id,
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string',
        ]);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy(Product $product)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function stokMenipis()
{
    abort_if(!auth()->user()->isAdmin(), 403);
    $products = Product::with(['category', 'supplier'])
        ->whereColumn('stock', '<=', 'min_stock')
        ->latest()
        ->paginate(10);
    return view('products.stok-menipis', compact('products'));
}
    }
