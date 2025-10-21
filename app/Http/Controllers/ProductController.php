<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('halaman-product', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $products = new Product();
        $products->name = "Makanan";
        $products->description = "Wnak";
        $products->price = 1000;
        $products->stock = 10;
        $products->save();
        return $products;

        // return response()->json([
        //     'status' => 201,
        //     'success' => true,
        //     'message' => 'Produk berhasil ditambahkan',
        //     'data' => $products
        // ]);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $products = Product::find(15);
        $products->id = 13;
        $products->name = "Berubah";
        $products->description = "Berubah";
        $products->price = 1;
        $products->stock = 1;
        $products->save();
        return $products;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $products = Product::find(13);
        $products->delete();
        return $products;
    }
}
//return response()->json(
            //[
                //'status' => 200,
                //'success' => true,
                //'message' => 'Products berhasil ditampilkan',
                //'data' => $products,
            //]
        //);

        // "<h1>Product List</h1>
        //         <table border='1' cellpadding='10' cellspacing='0'>
        //             <tr>
        //                 <th>Nomor</th>
        //                 <th>Name</th>
        //                 <th>Description</th>
        //                 <th>Price</th>
        //                 <th>Stock</th>
        //             </tr>
        //             <tr>
        //                 <td>{{ $product->id }}</td>
        //             </tr>
        //             </table>";