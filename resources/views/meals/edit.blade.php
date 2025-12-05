    @extends('layouts.admin_layout')
    @section('content')

    <h2 class="text-center mt-5 mb-5" style="font-size: 80px">Edit Meal</h2>
    <form action="{{ route('admin.meals.update',$meal->id) }}"  method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" id="" class="form-control @error('name') is-invalid
            @enderror" value="{{ $meal->name }}">
            @error('name')
        <div class="alert alert-danger">{{ $message }}</div>
            
        @enderror
        </div>
        <div class="mb-3">
            <label for="description">Description</label>
            <input type="text" name="description" id="" class="form-control @error('description') is-invalid
                
            @enderror" value="{{ $meal->description }}">
            @error('description')
        <div class="alert alert-danger">{{ $message }}</div>
            
        @enderror
        </div>
        <div class="mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" id="" class="form-control @error('price') is-invalid
                
            @enderror" value="{{ $meal->price }}">
            @error('price')
        <div class="alert alert-danger">{{ $message }}</div>
            
        @enderror
        </div>
        <div class="mb-3">
            <label for="category">Category</label>
      <select name="category_id" class="form-select @error('category_id') is-invalid
          
      @enderror" >
@foreach ($categories as $category)
<option value="{{ $category->id }}" {{ $category->id ==
$meal->category_id ? 'selected' : '' }}>{{ $category->name
}}</option>
@endforeach
</select>
            @error('cateory_id')
        <div class="alert alert-danger">{{ $message }}</div>
            
        @enderror
        </div>
        <div class="mb-3">
            <label for="image">Image</label>
        <input type="file" name="image" id="" class="form-control @error('image')
                
            @enderror">
    @if (isset($meal)&& $meal->image)
        <img src="{{ asset('storage/' . $meal->image) }}" width="50%" style="margin-top: 10px border- " alt="">
    @endif
            @error('image')
        <div class="alert alert-danger">{{ $message }}</div>
            
        @enderror
        
        </div>
        <button type="submit" class="btn btn-success mb-5 mt-5">Update</button>
    </form>

    @endsection