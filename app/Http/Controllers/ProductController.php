<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
     // $product=Product::all();
          $query= Product::query();
     // return response()->json($query->paginate(10));

       /* if($request->has('category')){
            $category = ucwords($request->query('category'));
            $query->where('category', $category);
        }
        $products = $query->get();*/

        if ($request->has('category')) {
            $category = ucwords($request->query('category'));
            $query->where('category',$category);
        }

         $products = $query->get();
        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $product= Product::create($request->all());
        return response()->json($product,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
     $product->update($request->all());
     return response()->json($product,);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
     $product->delete();
     return response()->json(["message" =>"deleted"]);
    }
}
