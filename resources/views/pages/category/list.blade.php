@extends('master')


@section('content')
<h1>Category list</h1>

<a href="{{route('category.create.form')}}" class="btn btn-primary">Add new Category</a>


<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">sl</th>
        <th scope="col">Category Name</th>
        <th scope="col">image</th>
        <th scope="col">address</th>
        <th scope="col">phone number</th>
        <th scope="col">descriotion
        <th scope="col">Status</th>
      </tr>
    </thead>
    <tbody>
  @foreach($categories as $cat) 

      <tr>
        <th scope="row">{{$cat->id}}</th>
        <td>{{ $cat->name }}</td>
        <td>{{ $cat->address }}</td>
        <td>{{ $cat->phone }}</td>
        <td>{{ $cat->description }}</td>
        <td>{{ $cat->status }}</td>
        <td>
          <a href="{{route('category.view',$cat->id)}}" class="btn btn-primary">View</a>
          <a href="" class="btn btn-warning">Edit</a>
          <a href="{{route('category.delete',$cat->id)}} " class="btn btn-danger">Delete</a>
        </td>
      </tr>

    @endforeach



    </tbody>
  </table>
</div>

@endsection