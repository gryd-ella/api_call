<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TechProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TechProductController extends Controller
{
    // List all products
    public function index()
    {
        return response()->json(TechProduct::all());
    }

    // Add a new product
    public function store(Request $request)
    {
        $product = TechProduct::create($request->all());
        return response()->json($product, 201);
    }

    // Update an existing product
    public function update(Request $request, TechProduct $techProduct)
    {
        $techProduct->update($request->all());
        return response()->json($techProduct);
    }

    // Delete a single product
    public function destroy(TechProduct $techProduct)
    {
        $techProduct->delete();
        return response()->json(['message' => 'Product deleted']);
    }

    // Delete all products and reset IDs
    public function truncate()
    {
        DB::table('tech_products')->truncate();
        return response()->json(['message' => 'All products deleted, IDs reset']);
    }
}
