<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        $products =Product::all();
        return response()->json($products);
    }

    public function show($id){
        $product =Product::findOrFail($id);
        return response()->json($product);
    }

    public function store(Request $request){
        // dd('hello');

        // $request->validate([
        //     'name'=>"required|string|min:2",
        //     'desc'=>"required|string|max:200",
        //     'price'=>"required|numeric",
        //     'image'=>"required|image|mimes:png,jpg,gif,jpeg,webp",
        // ]);


        $rules = [
            'name'=>"required|string|min:2",
            'desc'=>"required|string|max:200",
            'price'=>"required|numeric",
            'image'=>"required|image|mimes:png,jpg,gif,jpeg,webp",

        ];

        $validator = Validator::make($request->all(),$rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json($errors,422);
        }

        $imageName = time(). '_'.\Str::random(10).'.'.$request->image->extension();
        $request->image->move(public_path('uploads'),$imageName);

        $data=$request->all();

         $data['image']=$imageName;

        $product=Product::create( $data);
        return response()->json($product,201);
       
    }

    public function update($id,Request $request){
      
        $rules = [
            'name'=>"required|string|min:2",
            'desc'=>"required|string|max:200",
            'price'=>"required|numeric",
            'image'=>"required|image|mimes:png,jpg,gif,jpeg,webp",

        ];

        $validator = Validator::make($request->all(),$rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json($errors,422);
        }

            $product = Product::findOrFail($id);


        $data=$request->all();

        if ($request->image) {
            # code...
            $imageName = time(). '_'.\Str::random(10).'.'.$request->image->extension();
            $request->image->move(public_path('uploads'),$imageName);
    
    
             $data['image']=$imageName;
        }else{
            $data['image']=$product->image;
        }


        $product->update( $data);
        return response()->json($product,202);
       
    }

    public function destroy($id){
        $product =Product::findOrFail($id);
        $product->delete();
        $product->save();
        return response()->json([],204);
    }
}
