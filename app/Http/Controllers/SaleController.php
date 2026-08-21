<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = Sale::with('customer');

        if ($request->filled('search')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $sales = $query->latest()->paginate(10)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('quantity', '>', 0)->orderBy('name')->get();

        return view('sales.create', compact('customers', 'products'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Check stock availability first, before touching the database
        foreach ($validated['products'] as $row) {
            $product = Product::findOrFail($row['product_id']);

            if ($row['quantity'] > $product->quantity) {
                return back()->withInput()->with(
                    'error',
                    "Not enough stock for {$product->name}. Available: {$product->quantity}."
                );
            }
        }

        DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            $rows = [];

            foreach ($validated['products'] as $row) {
                $product = Product::findOrFail($row['product_id']);
                $subtotal = $product->price * $row['quantity'];
                $totalAmount += $subtotal;

                $rows[] = [
                    'product' => $product,
                    'quantity' => $row['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $sale = Sale::create([
                'customer_id' => $validated['customer_id'],
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'sale_date' => $validated['sale_date'],
            ]);

            foreach ($rows as $row) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $row['product']->id,
                    'quantity' => $row['quantity'],
                    'price' => $row['price'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['product']->decrement('quantity', $row['quantity']);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Sale recorded successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
        $sale->load('customer', 'user', 'items.product');

        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete sales.');
        }

        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $item) {
                $item->product?->increment('quantity', $item->quantity);
            }
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Sale deleted and stock restored.');

    }   
    // all working 
}
