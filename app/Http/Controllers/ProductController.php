<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product:: query()->get();
        return response()->json(["all products"=> $products]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'=> 'required|string|min:3',
            'price'=> 'required|numeric|min:0' ,
            'quantity'=>'required|integer|min:0',
            'description'=>'nullable|string|min:5'
        ]);
        $product= Product::create([
            "name"=> $request->name ,
            "price"=> $request->price ,
            "quantity"=> $request->quantity ,
            "description"=> $request->description
        ]);
        return response()->json(["new product added successfully"=>$product],201);
    }
     public function update (Request $request , $id)
    {
        $request->validate([
            'name'=> 'required|string|min:3',
            'price'=> 'required|numeric|min:0' ,
            'quantity'=>'required|integer|min:0',
            'description'=>'nullable|string|min:5'
        ]);
       $product= Product::findorfail($id);
       if(!$product)
       {
        return response()->json("this product not exists",404);
       }

       $product->name = $request->name ;
       $product->price = $request->price ;
       $product->quantity = $request->quantity ;
       $product->description = $request->description ;
       $product->save();

        return response()->json([" product edit successfully"=>$product],200);


    }
   public function show($id)
    {
        $product = Product::findorfail($id)->get();
        return response()->json([$product]);
    }
public function destroy($id)
{
    Product::findorfail($id)->delete();
    return response()->json(["the product deleted successfully"],200);
}
}
