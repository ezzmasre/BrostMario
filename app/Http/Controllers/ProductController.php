<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductValidation\StoreProductRequest;
use App\Http\Requests\ProductValidation\UpdateProductRequest;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use PHPUnit\Event\TestRunner\ExecutionAborted;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $product = Product::all();

            if ($product->isEmpty())
                return response()->json(['message' => 'No products found'], 404);
            return response()->json($product, 200);
        } catch (Exception $e) {
            return response()->json("nothing found", 404);
        }
        // List all products
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $valedat = $request->validated();
            $product = Product::create($valedat);
            return response()->json([
                'result' => $product,
                'message' => 'The reation successfull'
            ], 200);
        } catch (Exception $e) {
            return response()->json($e, 404);
        }
    }

    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' =>
            'No Product found'], 404);
        }
        return response()->json($product, 200);
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' =>
            'No Product found'], 404);
        }
        $valid = $request->validated();
        $product1 = $product->update($valid);
        return response()->json(['result' => $product, 'Update successful'], 200);
    }

    public function destroy($id)
    {

        $product = Product::find($id);
        if (!$product) {

            return  response()->json('No product found', 404);
        }
        $product->delete();
        return response()->json('Dealte successful', 200);
    }
    //
}
