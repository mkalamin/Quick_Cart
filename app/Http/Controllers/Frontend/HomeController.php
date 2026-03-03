<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function home(){
        $categories = Category::get()->take(8);
        $products = Product::all();
        return view('frontend.master',compact('categories','products'));
    }
}
