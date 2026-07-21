<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query();

        if ($request->filled('keyword')) {

            $products->where(
                $request->filter_by ?? 'item',
                'like',
                '%' . $request->keyword . '%'
            );
        }

        $products = $products
            ->orderBy('id', 'desc')
            ->paginate(10);


        return view('products.index', compact('products'));
    }


    public function create()
    {
        return view('products.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'item' => 'required|max:255',
            'description' => 'nullable',
            'brand' => 'nullable|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'quantity_alert' => 'nullable|integer',
        ]);

        // Generate Product Code
        $lastProduct = Product::latest('id')->first();
        $nextId = $lastProduct ? $lastProduct->id + 1 : 1;
        $code = 'P' . str_pad($nextId, 10, '0', STR_PAD_LEFT);

        // Generate Barcode (14 digits)
        do {
            $barcode = rand(10000000000000, 99999999999999);
        } while (Product::where('barcode', $barcode)->exists());

        Product::create([
            ...$validated,
            'id' => $nextId,
            'code' => $code,
            'barcode' => $barcode,
            'created_by' => auth()->id() ?? 1,
            'updated_by' => auth()->id() ?? 1,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'item' => 'required|max:255',
            'description' => 'nullable',
            'brand' => 'nullable|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'quantity_alert' => 'nullable|integer',
        ]);

        $product->update([
            ...$validated,
            'updated_by' => auth()->id() ?? 1,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Data deleted successfully.');
    }


    public function barcode($barcode)
    {
        $generator = new BarcodeGeneratorPNG();


        $image = $generator->getBarcode(
            $barcode,
            $generator::TYPE_CODE_128
        );


        return response($image)
            ->header('Content-Type', 'image/png');
    }
}
