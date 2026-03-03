@extends('master')

@section('content')
<h1>Category Form</h1>

<!-- name ,status, address,phone, description -->

<form action="{{route('category.store')}}" method="post">

@csrf

  <div class="form-group">
    <label for="name">Enter Category Name</label>
    <input name="c_name" placeholder="Enter Category Name here.." type="text" class="form-control" id="name" aria-describedby="emailHelp">
    
    </div>
  <div class="form-group">
    <label for="address">Enter Address</label>
    <input name="c_address" placeholder="Address" type="text" class="form-control" id="address">
  </div> 

  <div class="form-group">
    <label for="phone">Enter Phone Number</label>
    <input name="c_phone" type="text" class="form-control" id="phone">
  </div> 
  
  </div>
  <div class="form-group">
    <label for="desc">Enter description</label>
    <input name="c_description" type="text" class="form-control" id="desc">
  </div>

  <div class="form-group">
    <label for="image">Enter image</label>
    <input name="c_image" type="file" class="form-control" id="image">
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





