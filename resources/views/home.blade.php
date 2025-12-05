@extends('layouts/user_layout')
@section('content')

<!-- CATEGORY BUTTONS -->
<div class="text-center mb-5">
    @foreach ($categories as $category)
        <a href="{{ route('category.filter',$category->id) }}" 
           class="btn btn-outline-dark m-1 category-btn">
           {{ $category->name }}
        </a>
    @endforeach

    <a href="{{ route('home') }}" class="btn btn-outline-secondary m-1 category-btn">
        Show All
    </a>
</div>

<!-- MEALS GRID -->
<div class="row px-3">
    @forelse ($meals as $meal)
        <div class="col-md-4 mb-4">
            <div class="card meal-card h-100">

                @if ($meal->image)
                    <img src="{{ asset('storage/'.$meal->image) }}" 
                         alt="{{ $meal->name }}"
                         class="card-img-top">
                @endif

                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $meal->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($meal->description, 100) }}</p>

                    <p class="price-tag">${{ number_format($meal->price, 2) }}</p>

                    <span class="badge bg-warning text-dark px-3 py-2 mt-2">
                        {{ $meal->category->name }}
                    </span>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">No meals available for this category.</p>
    @endforelse
</div>

@endsection
