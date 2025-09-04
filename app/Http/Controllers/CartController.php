<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

// use Cart;

class CartController extends Controller
{


    
    public function index (){
        
    }

    
    public function add (Request $request){
        // Cart::add(
        //     $request->id;
        // )
        $product=Product::find($request->productId);
       Cart::add($product->id, $product->name,$request->qty, $product->price, 550, ['size' => 'large']);
    //    Cart::store('guest_cart_2');
        return response()->json(Cart::content(),200);

        
    }

    
    public function update(){
        
    }

    
    public function remove (){
        
    }

    
    public function clear (){
        
    }

    
    public function total (){
        
    }
}
