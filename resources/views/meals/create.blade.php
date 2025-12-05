@extends('layouts.admin_layout')
@section('content')

<h2 class="text-center mt-5 mb-5" style="font-size: 80px">Add Meal</h2>
<form action="{{ route('admin.meals.store') }}"  method="POST"  enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="name">Name</label>
        <input type="text" name="name" id="" class="form-control @error('name') is-invalid
        @enderror">
        @error('name')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
    </div>
    <div class="mb-3">
        <label for="description">Description</label>
        <input type="text" name="description" id="" class="form-control @error('description') is-invalid
            
        @enderror">
        @error('description')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
    </div>
    <div class="mb-3">
        <label for="price">Price</label>
        <input type="number" name="price" id="" class="form-control @error('price') is-invalid
            
        @enderror">
        @error('price')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
    </div>
    <div class="mb-3">
        <label for="category">Category</label>
        <select name="category_id" id="" class="form-select @error('category') is-invalid
            
        @enderror">
            <option value="">SelectCategory</option>
            @foreach ($categories as $category )
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('name')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
    </div>
    <div class="mb-3">
        <label for="image">Image</label>
        <input type="file" name="image" id="" class="form-control @error('image') is-invalid
            
        @enderror">
        @error('image')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
    </div>
    <button type="submit" class="btn btn-success">Add</button>
</form>

@endsection