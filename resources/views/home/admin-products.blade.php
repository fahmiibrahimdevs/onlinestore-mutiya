@extends('layouts.app')

@section('title', 'Admin Products - MintyPulls')

@section('content')

<style>
    .admin-title {
        font-size: 42px;
        font-weight: 900;
        color: #8FD6C8;
        letter-spacing: 1px;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.1);
        margin-bottom: 8px;
    }

    .admin-subtitle {
        color: white;
        font-weight: 600;
        margin-bottom: 0;
    }

    .admin-header-box {
        background:
            radial-gradient(circle at top left, rgba(255, 158, 199, 0.35), transparent 30%),
            linear-gradient(135deg, rgba(255, 241, 248, 0.95), rgba(232, 255, 248, 0.95));
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 14px 32px rgba(92, 35, 141, 0.16);
        margin-bottom: 35px;
    }

    .admin-header-box h1 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 8px;
    }

    .admin-header-box p {
        color: #5C238D;
        font-weight: 600;
        margin-bottom: 0;
    }

    .add-btn {
        background-color: #8FD6C8;
        color: #5C238D;
        font-weight: 900;
        border-radius: 16px;
        padding: 12px 24px;
        text-decoration: none;
        transition: 0.3s ease;
        display: inline-block;
    }

    .add-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(111, 184, 170, 0.4);
    }

    .admin-card {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        background-color: white;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.16);
        transition: 0.3s ease;
        height: 100%;
        position: relative;
    }

    .admin-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 36px rgba(92, 35, 141, 0.25);
    }

    .admin-product-img {
        height: 300px;
        width: 100%;
        object-fit: contain;
        padding: 12px;
        background-color: #fff7fd;
    }

    .admin-product-name {
        color: #5C238D;
        font-weight: 900;
        font-size: 18px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 10px;
    }

    .admin-product-text {
        color: #5C238D;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .weekly-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: #ff9ec7;
        color: white;
        font-weight: 900;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        box-shadow: 0 6px 14px rgba(92, 35, 141, 0.18);
    }

    .not-weekly-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: rgba(143, 214, 200, 0.9);
        color: #5C238D;
        font-weight: 900;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        box-shadow: 0 6px 14px rgba(92, 35, 141, 0.12);
    }

    .edit-btn {
        background-color: #8FD6C8;
        color: #5C238D;
        font-weight: 900;
        border-radius: 14px;
        padding: 9px 18px;
        text-decoration: none;
        transition: 0.3s ease;
        border: none;
        display: inline-block;
        width: 100%;
        text-align: center;
    }

    .edit-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-2px);
    }

    .delete-btn {
        background-color: #ff7474;
        color: white;
        font-weight: 900;
        border-radius: 14px;
        padding: 9px 18px;
        border: none;
        transition: 0.3s ease;
        width: 100%;
    }

    .delete-btn:hover {
        background-color: #ff4f4f;
        transform: translateY(-2px);
    }

    .empty-admin-box {
        background-color: white;
        border-radius: 24px;
        padding: 40px;
        text-align: center;
        color: #5C238D;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.16);
    }

    @media (max-width: 768px) {
        .admin-header-box {
            text-align: center;
        }

        .admin-title {
            font-size: 34px;
        }

        .admin-product-img {
            height: 260px;
        }
    }
</style>

@if (session('success'))
    <div class="alert alert-success" style="border-radius: 16px; font-weight: 700; color: #5C238D; background-color: #8FD6C8; border: none;">
        {{ session('success') }}
    </div>
@endif

<div class="admin-header-box">

    <div class="row align-items-center g-3">

        <div class="col-md-8">
            <h1>Manage Pokémon Cards</h1>
            <p>
                Add, edit, delete, and manage Weekly Picks for the MintyPulls product catalog.
            </p>
        </div>

        <div class="col-md-4 text-md-end">
            <a href="{{ route('home.create') }}" class="add-btn">
                Add Product
            </a>
        </div>

    </div>

</div>

<div class="text-center mb-4">
    <h2 class="admin-title">Admin Product List</h2>
    <p class="admin-subtitle">
        Manage all cards displayed in the customer catalog.
    </p>
</div>

@if (isset($viewData["products"]) && count($viewData["products"]) > 0)

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-5 g-3">

        @foreach ($viewData["products"] as $product)

            <div class="col">

                <div class="card admin-card mb-4">

                    @if ($product->is_weekly_pick)
                        <span class="weekly-badge">Weekly Pick</span>
                    @else
                        <span class="not-weekly-badge">Regular</span>
                    @endif

                    @if ($product->image)
                        <img src="{{ asset('img/' . $product->image) }}" class="card-img-top admin-product-img" alt="{{ $product->name }}">
                    @else
                        <div class="admin-product-img d-flex align-items-center justify-content-center">
                            No Image
                        </div>
                    @endif

                    <div class="card-body text-center">

                        <h5 class="admin-product-name">
                            {{ $product->name }}
                        </h5>

                        <p class="admin-product-text">
                            Price: Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="admin-product-text">
                            Stock: {{ $product->stock }}
                        </p>

                        <div class="row g-2 mt-3">

                            <div class="col-6">
                                <a href="{{ route('home.edit', $product->id) }}" class="edit-btn">
                                    Edit
                                </a>
                            </div>

                            <div class="col-6">
                                <form action="{{ route('home.delete', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="empty-admin-box">
        <h4 style="font-weight: 900;">No products yet</h4>
        <p>Add your first Pokémon card product to start building the MintyPulls catalog.</p>

        <a href="{{ route('home.create') }}" class="add-btn mt-2">
            Add Product
        </a>
    </div>

@endif

@endsection