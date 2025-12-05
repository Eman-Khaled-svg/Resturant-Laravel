@extends('layouts.admin_layout')
@section('content')
<h2 class="text-center mt-5" style="font-size: 60px">Categories</h2>
<a href="{{ route('admin.category.create') }}" class='btn btn-success mb-4 mt-4'>Add new category</a>

<table class="table table-bordered mt-4">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td><a href="{{ route('admin.category.edit',$category) }}" class="btn btn-warning w-25 ">Edit</a>
                    <form action="{{ route('admin.category.destroy',$category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                    <button class="btn btn-danger w-25 " onclick="retrun('are u sure?')">Delete</button></form></td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection