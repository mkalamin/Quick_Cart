<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function list(){
$allcustomers = Customer::all();
    return view('pages.customer.list',compact('allcustomers'));
    }

    public function form(){

    return view('pages.customer.form');
    }


    public function store(Request $request){

    //dd($request->all());
    Customer::create([
        'name'=> $request->customer_name,
        'email'=> $request->customer_email,
        'phone'=> $request->customer_phone,
        'address'=> $request->customer_address,
        'status'=> $request->status,
    ]);
    return redirect()->route('customer.list');
    }

public function delete($c_id){
    $customer = Customer::find($c_id)->delete();
    return redirect()->back();
}

public function view($c_id){
    $customer = Customer::find($c_id);
    return view('pages.customer.view',compact('customer'));
}

public function edit($c_id){
    $customer = Customer::find($c_id);
    return view('pages.customer.edit',compact('customer'));

}
public function update(Request $request, $c_id){
    $allcustomers = Customer::findOrfail($c_id);

    $allcustomers->update([
    'name'=>$request->customer_name,
    'email'=>$request->customer_email,
    'phone'=>$request->customer_phone,
    'address'=>$request->customer_address,
    'status'=>$request->status,
    ]);
    return redirect()->route('customer.list');

}


}

