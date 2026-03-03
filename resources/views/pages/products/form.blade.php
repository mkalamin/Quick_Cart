@extends('master')

@section('content')
<h1>Product Form</h1>
<!--name,price,stock,status,description,action-->

<form action="{{route('product.store')}}" method='post'>

@csrf

     <div class="form-group">
    <label for="name">Enter Name</label>
    <input name="product_name" placeholder="Enter Name here..." type="text" class="form-control" id="name" aria-describedby="emailHelp">
    </div>

    <label for="name">Select Category</label>

  <select class="form-select" aria-label="Default select example" name="category_id">
  <option selected value="">Select Category</option>
    @foreach($categories as $cat)

    <option value="{{$cat->id}}">{{$cat->name}}</option>

    @endforeach
</select>

    <div class="form-group">
    <label for="">Enter description</label>
    <input name="product_description" placeholder="Enter description" type="text" class="form-control" id="desc" aria-describedby="emailHelp">
    </div>

    <div class="form-group">
    <label for="price">enter product Price</label>
    <input name="product_price" placeholder="Price here.." type="number" class="form-control" id="price" >
    </div>

    <div class="form-group">
    <label for="stock">Enter product Stock</label>
    <input name="product_stock" placeholder="Product stock here .." type="number" class="form-control" id="stock" aria-describedby="emailHelp">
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