@extends('master')

@section('content')
<h1>Product list</h1>
<a href="{{route('product.form')}}" class='btn btn-primary'>Add New Product</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
  <thead>
    <tr>
      <th scope="col">serial</th>
      <th scope="col">product name</th>
      <th scope="col">category name</th>
      <th scope="col">price</th>
      <th scope="col">stock</th>
      <th scope="col">status</th>
      <th scope="col">description</th>
      <th scope="col">action</th>

    </tr>
  </thead>
  <tbody>
    @foreach($allproducts as $product)
    <tr>
      <th scope="row">{{$product->id}}</th>
      <td>{{$product->name}}</td>
      <td>{{$product->category_id}}</td>
      <td>{{$product->price}}</td>
      <td>{{$product->stock}}</td>
      <td>{{$product->status}}</td>
      <td>{{$product->description}}</td>
      <td>
        <a href="" class="btn btn-primary">View</a>
        <a href="" class="btn btn-warning">Edit</a>
        <a href="{{route('product.delete',$product->id)}}" class="btn btn-danger">Delete</a>
</td>
    
@endforeach

    </tr>
    
  </tbody>
</table>


@endsection