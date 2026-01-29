<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function store(StoreSaleRequest $request)
    {
        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->quantity) {
            return response()->json(['error' => 'not enough stock..'], 400);
        }

        $product->quantity -= $request->quantity;
        $product->save();

        $sale = Sale::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity
        ]);

        return response()->json($sale, 201);
    }
}
