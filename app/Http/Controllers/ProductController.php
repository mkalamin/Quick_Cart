<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(){

    $allproducts= Product::all();

return view('pages.products.list',compact('allproducts'));
    }

public function form(){

$categories= Category::with('products')->get();
    return view('pages.products.form',compact('categories'));
}

public function store(Request $request){
 //dd($request->all());

 Product::create([
    'name'=> $request->product_name,
    'category_id'=> $request->category_id,
    'description'=> $request->product_description,
    'price'=> $request->product_price,
    'stock'=> $request->product_stock,
    'status'=> $request->status,
 ]);
 return redirect()->route('product.list');
}
public function delete($id){

    Product::find($id)->delete();
    
    return redirect()->back();
}


}

