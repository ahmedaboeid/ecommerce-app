<?php
namespace App\Http\Controllers;

use App\Models\Product;

class ProductsController extends Controller{

    public function index(){
        $products= Product :: with('user')->get(); 
        return view('front.products.index',['products'=>$products] );
    }

    public function show($id){
        $Product = Product::findOrFail($id);
        $products=Product::inRandomOrder()->take(3)->get();
        return view('front.products.show',['Product'=>$Product,"products"=>$products]);
    }
}