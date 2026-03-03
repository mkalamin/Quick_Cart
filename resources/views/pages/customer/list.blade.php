@extends('master')
@section('content')
<h1>Customer list </h1>

<a href="{{route('customer.form')}}" class="btn btn-primary">Add New Customer</a>
<table class="table table-bordered table-striped">
    <thead>
        <tr> <!-- customer name, email, phone, address, status -->
            <th scope="col">Serial</th>
            <th scope="col">Customer Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Address</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($allcustomers as $customer)
    <tr>
     <th scope="row">{{$customer->id}}</th>
     <td>{{$customer->name}}</td>
     <td>{{$customer->email}}</td>
     <td>{{$customer->phone}}</td>
     <td>{{$customer->address}}</td>
     <td>{{$customer->status}}</td>
     <td>
        <a href="{{route('customer.view',$customer->id)}}" class="btn btn-primary">View</a>
        <a href="{{route('customer.edit',$customer->id)}}" class="btn btn-warning">Edit</a>
        <a href="{{route('customer.delete',$customer->id)}}" class="btn btn-danger">Delete</a>
</td>
       
            @endforeach

</tr>
        
     
    </tbody>
</table>




@endsection
