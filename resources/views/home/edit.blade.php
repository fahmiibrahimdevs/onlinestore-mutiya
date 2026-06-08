@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<h1 class="text-white mb-4">Edit Product</h1>

<form action="{{ route('home.update', $viewData['product']->id) }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="text-white">Product Name</label>
        <input type="text" name="name" class="form-control" value="{{ $viewData['product']->name }}">
    </div>

    <div class="mb-3">
        <label class="text-white">Price</label>
        <input type="text" name="price" class="form-control" value="{{ $viewData['product']->price }}" inputmode="numeric">
    </div>

    <div class="mb-3">
        <label class="text-white">Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ $viewData['product']->stock }}">
    </div>

    <div class="mb-3">
        <label class="text-white">Current Image</label><br>

        @if ($viewData['product']->image)
            <img src="{{ asset('img/' . $viewData['product']->image) }}" style="height: 340px; object-fit: contain;" class="mb-3">
        @else
            <p class="text-white">No image</p>
        @endif
    </div>

    <div class="mb-3">
        <label class="text-white">Change Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label class="text-white d-block">Weekly Pick</label>

        <div class="form-check">
            <input 
                class="form-check-input" 
                type="checkbox" 
                name="is_weekly_pick" 
                value="1" 
                id="weeklyPickEdit"
                {{ $viewData['product']->is_weekly_pick ? 'checked' : '' }}
            >

            <label class="form-check-label text-white" for="weeklyPickEdit">
                Show this product in Weekly Picks
            </label>
        </div>
    </div>


    <button type="submit" class="btn px-4 py-2" style="background-color: #8FD6C8; color: #5c238d; font-weight: 600; border-radius: 12px;">
        Update Product
    </button>

</form>

@endsection