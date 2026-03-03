@extends('master')
@section('content')
<h1>Customer Form</h1>

<form action="{{route('customer.store')}}" method="post">

@csrf
<!-- customer name, email, phone, address, status -->
 <div class="form-group">
    <label for="name">Enter Customer Name</label>
    <input name="customer_name" placeholder="Enter customer name here.." 
    type="text" class="form-control" id="name"> 
</div>

<div class="form-group">
    <label for="email">Enter Email Address</label>
    <input name="customer_email" placeholder="Email here.." 
    type="email" class="form-control" id="email"> 
</div>

<div class="form-group">
    <label for="phone">Enter phone number</label>
    <input name="customer_phone" placeholder="01XXXXXXXXX" aria-describrdby="phoneHelp"
    type="tel" class="form-control" id="phone">
</div>

<div class="form-group">
    <label for="address">Address</label>
    <input name="customer_address" placeholder="Enter address here.." 
    type="text" class="form-control" id="address">
</div>

 <div class="form-group">
    <label for="status">Select Status</label>
    <select name="status" id="status" class="form-control">
      <option value="active">Active</option>
      <option value="inactive">In Active</option>
    </select>
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>




@endsection