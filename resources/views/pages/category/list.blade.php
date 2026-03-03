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
  @foreach($puddingBox as $pudding) 

      <tr>
        <th scope="row">{{$pudding->id}}</th>
        <td>{{ $pudding->name }}</td>
        <td>{{ $pudding->address }}</td>
        <td>{{ $pudding->phone }}</td>
        <td>{{ $pudding->description }}</td>
        <td>{{ $pudding->status }}</td>
        <td>
          <a href="{{route('category.view',$pudding->id)}}" class="btn btn-primary">View</a>
          <a href="" class="btn btn-warning">Edit</a>
          <a href="{{route('category.delete',$pudding->id)}} " class="btn btn-danger">Delete</a>
        </td>
      </tr>

    @endforeach



    </tbody>
  </table>
</div>

@endsection