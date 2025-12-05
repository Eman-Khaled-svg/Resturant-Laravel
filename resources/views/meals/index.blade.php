@extends('layouts.admin_layout')
@section('content')

<h2 class="text-center mt-5" style="font-size: 80px"> Meals</h2>
<a href="{{ route('admin.meals.create') }}" class="btn btn-success mt-5 mb-5">Add meal</a>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
    
@endif
<table class="table">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($meals as $meal )
             <tr>
                <td>{{ $meal->id }}</td>
            <td>{{ $meal->name }}</td>
            <td>{{ $meal->price }}</td>
            <td>{{ $meal->category->name }}</td>
            <td>@if ($meal->image)
                <img src="{{ asset('storage/'.$meal->image) }}" width="80" alt="">
            @endif</td>
            <td><a href="{{ route('admin.meals.edit',$meal) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('admin.meals.destroy',$meal) }}" method="POST" class=" d-inline">
                    @csrf
                    @method('DELETE')
               <button class="btn btn-danger  " onclick="return confirm('Delete?')">Delete</button>
            </form>
        </td>
        </tr>
        @endforeach
       
    </tbody>
</table>


@endsection