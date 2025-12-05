@extends('layouts.admin_layout')
@section('content')

<h1 class="text-center mt-5" style="font-size: 80px">Add new category</h1>
<a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary mt-3 mb-4">All categories</a>

{{-- @if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error )
        <li>{{ $error }}</li>
            
        @endforeach
    </ul>
</div>
@endif --}}
<form action="{{ route('admin.category.update',$category->id) }}" method="post">
    @csrf
    @method('PUT')
    <input type="text" name="name" id="name"  value="{{ $category->name }}" placeholder="Category name:" class="form-control mb-3 @error('name') is-invalid @enderror" >
       @error('name')\
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
        
    <input type="text" name="slug" id="name" value="{{ $category->slug }}" placeholder="Category slug:" class="form-control mb-3 @error('name') is-invalid @enderror" >
    @error('slug')
    <div class="alert alert-danger">{{ $message }}</div>
        
    @enderror
        

    <button class="btn btn-success" type="submit">Add</button>
</form>


@endsection