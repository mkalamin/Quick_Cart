@extends('master')
@section('content')
<h1> Customer Details</h1>

<table class="table table-bordered">
    <tr>
        <th>Customer Name</th>
        <td>{{ $customer->name }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $customer->email }}</td>
    </tr>
    <tr>
        <th>Phone</th>
        <td>{{ $customer->phone }}</td>
    </tr>
    <tr>
        <th>Address</th>
        <td>{{ $customer->address }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ $customer->status }}</td>
    </tr>
    @endsection