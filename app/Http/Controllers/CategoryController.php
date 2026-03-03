<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     public function list()
     {

      $puddingBox = Category::all();

      return view('pages.category.list', compact('puddingBox'));   
     }


     public function createForm()
     {
        return view('pages.category.form');   
     }


     public function storeCategory(Request $request)
     {

    //dd($request->all());
   //model function  - Eloquent ORM
   
    //insert into table_name value();

      Category::create([
         //bam pase column name => dan pase input field er name
         'name'=> $request->c_name,
         'address'=> $request->c_address,
         'phone'=> $request->c_phone,
         'description'=> $request->c_description,
         'status' => $request->status,
      ]);


      return redirect()->route('category.list');

     }
     public function deleteCategory($cat_id){
      $category = Category::find($cat_id)->delete();
      
      return redirect()->back();
     }
   
     public function viewCategory($c_id){

   $category= Category::find($c_id);
   return view ('pages.category.view',compact('category'));
     }
     
}
