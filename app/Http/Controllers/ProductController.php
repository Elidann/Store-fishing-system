<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 

    // private array para di na seperate database table 
    private array $categories = [
        'Rod & Reel', 'Fishing Line', 'Hooks', 'Lures & Baits', 'Nets', 'Tackle Box', 'Other',
    ];

    public function index(Request $request)
    {
        //
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => $this->categories,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('products.create', ['categories' => $this->categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Fishing material added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
        return view('products.show', compact('product'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
        return view('products.edit', [
            'product' => $product,
            'categories' => $this->categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Fishing material updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete fishing materials.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Fishing material deleted successfully.');

    }   

    // all good normal user underline red 
}
