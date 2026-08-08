<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;

class ProductController extends Controller
{

    public function index(Request $request){

        $path = storage_path('app/products.json');

        if (!File::exists($path)) {
        File::put($path, json_encode([]));
        }

        $products = json_decode(File::get($path), true);

        if (!is_array($products)) {
        $products = [];
        }

        usort($products, function ($a, $b) {
            return strtotime($b['datetime']) - strtotime($a['datetime']);
        });


        $editProduct = null;

        if ($request->has('edit')) {

        foreach ($products as $product) {

            if (isset($product['id']) && $product['id'] == $request->edit) {
                $editProduct = $product;
                break;
            }
        }
        }

        return view('products', compact('products', 'editProduct'));

    }


    public function store(Request $request){

        $request->validate([
            'product_name' => 'required',
            'quantity' => 'required',
            'price' => 'required',
        ]);

        $product = [
            'id' => $request->id ?? uniqid(),
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'datetime' => $request->datetime ?? now()->format('Y-m-d H:i:s')
        ];

        $path = storage_path('app/products.json');

        if (!File::exists($path)) {
        File::put($path, json_encode([]));
        }


        $products = json_decode(File::get($path), true);


        if (!is_array($products)) {
        $products = [];
        }

        if ($request->filled('id')) {

            foreach ($products as $key => $value) {

                if ($value['id'] == $request->id) {
                    $products[$key] = $product;
                    break;
                }

            }
        } else {
        $products[] = $product;
        }

        File::put($path, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json([
            'status' => true,
            'message' => 'Product Saved Successfully',
            'product' => $product,
            'products' => $products
        ]);

    }



    public function edit($id){

        $path = storage_path('app/products.json');

        if (!File::exists($path)) {
            return response()->json([
                'message' => 'File not found'
            ], 404);
        }

        $products = json_decode(File::get($path), true);

        foreach ($products as $product) {

            if ($product['id'] == $id) {

                return response()->json([
                    'status' => true,
                    'product' => $product
                ]);

            }

        }

        return response()->json([
            'status' => false,
            'message' => 'Product not found'
        ], 404);

    }


    public function delete($id){

        $path = storage_path('app/products.json');

        if (!File::exists($path)) {
            return response()->json([
                'message' => 'File not found'
            ], 404);
        }

        $products = json_decode(File::get($path), true);

        foreach ($products as $key => $product) {

            if ($product['id'] == $id) {
                unset($products[$key]);
                break;
            }
        }

        $products = array_values($products);

        File::put($path, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json([
            'status' => true,
            'message' => 'Product Deleted Successfully',
            'products' => $products
        ]);


    }

    
}
