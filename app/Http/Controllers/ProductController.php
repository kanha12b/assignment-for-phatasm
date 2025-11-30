<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $name = $request->name;

        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        // if slug exists
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // SKU from name + random number
        $prefix = strtoupper(Str::substr($name, 0, 3));
        $randomNumber = rand(100, 999);
        $sku = $prefix . '-' . $randomNumber;

        $product = Product::create([
            'name' => $name,
            'slug' => $slug,
            'sku' => $sku,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'message' => 'Product created successfully.',
            'product' => $product
        ], 201);
    }
}
