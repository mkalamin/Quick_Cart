@extends('master')

@section('content')

<h1> Category Details </h1>


<div>

    <p><strong>Category Name:</strong> {{$category->name}}</p>
    <p><strong>Address:</strong> {{$category->address}}</p>
    <p><strong>Phone Number:</strong> {{$category->phone}}</p>
    <p><strong>Description:</strong> {{$category->description}}</p>
    <p><strong>Status:</strong> {{$category->status}}</p>
</div>


@endsection