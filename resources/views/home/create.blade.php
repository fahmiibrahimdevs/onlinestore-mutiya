@extends('layouts.app')

@section('title', 'Create Product')

@section('content')

<h1 class="text-white mb-4">Create Product</h1>

<form action="{{ route('home.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label class="text-white">Product Name</label>

        <input type="text" name="name" class="form-control">

    </div>

    <div class="mb-3">

        <label class="text-white">Price</label>

        <input type="text" name="price" class="form-control" inputmode="numeric">

    </div>

    <div class="mb-3">

        <label class="text-white">Stock</label>

        <input type="number" name="stock" class="form-control">

    </div>

    <div class="mb-3">

        <label class="text-white">Product Image</label>

        <input type="file" name="image" class="form-control">

    </div>

    <div class="mb-3">
        <label class="text-white d-block">Weekly Pick</label>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_weekly_pick" value="1" id="weeklyPickCreate">
            <label class="form-check-label text-white" for="weeklyPickCreate">
                Show this product in Weekly Picks
            </label>
        </div>
    </div>

    <button type="submit" class="btn px-4 py-2" style="background-color: #9be0d3; color: #5c238d; font-weight: 600; border-radius: 12px;">
        Add Product
    </button>

</form>

@endsection