<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Product::query();

        if ($request->filled('code')) {
            $query->where('code', 'like', "%{$request->get('code')}%");
        }

        $products = $query->paginate(20)->withQueryString();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $services = Service::all();
        // $templates = Product::whereNull('product_template_id')->get();
        return view('products.create', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:products,code',
            'description' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unitPrice' => 'required|integer',
        ]);
        $product = Product::create($data);
        return redirect()->route('products.show', $product);
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $services = Service::all();
        return view('products.edit', compact('product', 'services'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:products,code,' . $product->id,
            'description' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unitPrice' => 'required|integer',
        ]);

        $product->update($data);
        return redirect()->route('products.show', $product)->with('success', 'Produto atualizado com sucesso!');;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
