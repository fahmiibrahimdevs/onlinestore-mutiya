@extends('layouts.app')

@section('title', 'Products')

@section('content')

<style>
    .products-title {
        font-size: 42px;
        font-weight: 900;
        color: #8FD6C8;
        letter-spacing: 1.2px;
        text-align: center;
        margin-bottom: 8px;

        text-shadow:
            0 4px 10px rgba(92, 35, 141, 0.65),
            0 0 18px rgba(143, 214, 200, 0.55);
    }

    .products-subtitle {
        color: white;
        text-align: center;
        font-weight: 700;
        margin-bottom: 35px;

        text-shadow:
            0 3px 8px rgba(92, 35, 141, 0.70),
            0 0 12px rgba(255, 255, 255, 0.25);
    }

    .weekly-title {
        font-size: 36px;
        font-weight: 900;
        color: #ff7eb6;
        text-align: center;
        margin-bottom: 8px;

        text-shadow:
            0 4px 10px rgba(92, 35, 141, 0.70),
            0 0 18px rgba(255, 158, 199, 0.55);
    }

    .section-subtitle {
        color: white;
        text-align: center;
        font-weight: 700;
        margin-bottom: 24px;
        opacity: 0.95;

        text-shadow:
            0 3px 8px rgba(92, 35, 141, 0.70),
            0 0 12px rgba(255, 255, 255, 0.25);
    }

    .product-card {
        border: none;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.16);
        transition: 0.3s ease;
        height: 100%;
        position: relative;

        background:
            linear-gradient(
                125deg,
                #ffffff 0%,
                #eeeeF3 22%,
                #f9f9fb 42%,
                #e6edf0 62%,
                #ffffff 100%
            );
    }

    .product-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                115deg,
                transparent 0%,
                rgba(41, 62, 58, 0.205) 24%,
                rgba(169, 132, 147, 0.297) 45%,
                rgba(255, 255, 255, 0.28) 58%,
                rgba(63, 38, 94, 0.245) 75%,
                transparent 100%
            );
        opacity: 0.85;
        pointer-events: none;
        z-index: 0;
    }

    .product-card > * {
        position: relative;
        z-index: 1;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 36px rgba(13, 4, 21, 0.385);
    }

    .weekly-card {
        border: 3px solid #ff9ec7;
    }

    .product-img {
        height: 320px;
        width: 100%;
        object-fit: contain;
        padding: 10px;
        background: transparent;
        display: block;
        border: none;
        outline: none;
    }

    .product-card .card-body {
        background: transparent;
    }

    .product-name {
        color: #5c238d;
        font-weight: 900;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: default;

        text-shadow:
            0 2px 5px rgba(255, 255, 255, 0.75);
    }

    .product-text {
        color: #5c238d;
        font-weight: 700;

        text-shadow:
            0 2px 5px rgba(255, 255, 255, 0.75);
    }

    .cart-btn {
        background:
            linear-gradient(
                120deg,
                #9ee4d6 0%,
                #7ee7d2 22%,
                #77e9d4 42%,
                #a4eedf 62%,
                #a0ecdd 82%,
                #91f0dd 100%
            );
        background-size: 240% 240%;

        color: #5c238d;
        font-weight: 900;
        border-radius: 12px;
        transition: 0.3s ease;
        border: none;

        box-shadow:
            0 5px 12px rgba(143, 214, 200, 0.45),
            inset 0 1px 4px rgba(255, 255, 255, 0.7);

        position: relative;
        overflow: hidden;
        animation: greenHolo 4s ease infinite;
    }

    .cart-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -80%;
        width: 60%;
        height: 100%;

        background: linear-gradient(
            120deg,
            transparent,
            rgba(255, 255, 255, 0.70),
            transparent
        );

        transform: skewX(-25deg);
        transition: 0.6s ease;
    }

    .cart-btn:hover {
        background-position: right center;
        color: #5c238d;
        transform: translateY(-2px);

        box-shadow:
            0 8px 18px rgba(143, 214, 200, 0.65),
            0 0 18px rgba(184, 255, 241, 0.65);
    }

    .cart-btn:hover::before {
        left: 130%;
    }

    @keyframes greenHolo {
        0% {
            background-position: left center;
        }

        50% {
            background-position: right center;
        }

        100% {
            background-position: left center;
        }
    }

    .out-stock-btn {
        background-color: #d6d6d6;
        color: #777;
        font-weight: 900;
        border-radius: 12px;
        cursor: not-allowed;
        opacity: 0.8;
        border: none;
    }

    .out-stock-btn:hover {
        background-color: #d6d6d6;
        color: #777;
        transform: none;
    }

    .empty-box {
        background-color: white;
        border-radius: 22px;
        padding: 35px;
        text-align: center;
        color: #5C238D;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.16);
    }

    .search-filter-box {
        background: rgba(255,255,255,0.22);
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 12px 28px rgba(92,35,141,0.14);
        max-width:900px;
        margin:auto;
        display:flex;
        gap:10px;
        justify-content:center;
        align-items:center;
    }

    .search-input {
        border-radius: 16px;
        border:none;
        padding:12px 16px;
        color:#5C238D;
        font-weight:700;
        flex-grow:1;
    }

    .search-input:focus {
        box-shadow:0 0 0 4px rgba(143,214,200,0.35);
        border:none;
    }

    .search-btn,
    .sort-select {
        background-color:#8FD6C8;
        color:#5C238D;
        font-weight:900;
        border-radius:16px;
        padding:12px 18px;
        border:none;
        text-decoration:none;
        display:inline-block;
        text-align:center;
        transition:0.3s ease;
    }

    .search-btn:hover,
    .sort-select:hover {
        background-color:#6FB8AA;
        color:white;
        transform:translateY(-2px);
    }

    .sort-select {
        width:130px;
        height:42px;
        font-size:14px;
    }
</style>

@if (session('success'))
<div class="alert alert-success" style="border-radius:16px; font-weight:700; color:#5C238D; background-color:#8FD6C8; border:none;">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger" style="border-radius:16px; font-weight:700; border:none;">
    {{ session('error') }}
</div>
@endif

<form id="search-form" action="{{ route('products.search') }}" method="GET">
    <div class="search-filter-box mb-4">
        <input 
            type="text" 
            name="query" 
            class="search-input" 
            placeholder="Search Pokémon card..." 
            value="{{ request('query') }}"
        >

        <button type="submit" class="search-btn">
            Search
        </button>

        <select class="sort-select" onchange="location=this.value;">
            <option value="{{ route('home.products') }}">Filter</option>
            <option value="{{ route('products.price','asc') }}">Harga terendah</option>
            <option value="{{ route('products.price','desc') }}">Harga tertinggi</option>
            <option value="{{ route('products.latest') }}">Terbaru</option>
            <option value="{{ route('products.name') }}">Nama kartu</option>
        </select>
    </div>
</form>

<div class="text-center mb-5">
    <h1 class="products-title">
        {{ $viewData["title"] }}
    </h1>

    <p class="products-subtitle">
        Browse cute, rare, and collector-ready Pokémon cards from MintyPulls.
    </p>
</div>

@if (isset($viewData["weeklyPicks"]) && count($viewData["weeklyPicks"]) > 0)
<div class="mb-5">
    <h2 class="weekly-title">
        Weekly Picks
    </h2>

    <p class="section-subtitle">
        Special cards selected by MintyPulls this week.
    </p>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-5 g-3">
        @foreach ($viewData["weeklyPicks"] as $product)
        <div class="col">
            <div class="card product-card weekly-card mb-4">

                @if ($product->image)
                    <img 
                        src="{{ asset('img/'.$product->image) }}" 
                        class="product-img" 
                        alt="{{ $product->name }}"
                    >
                @else
                    <div class="product-img d-flex align-items-center justify-content-center">
                        No Image
                    </div>
                @endif

                <div class="card-body text-center">
                    <h5 class="product-name mb-2">
                        {{ $product->name }}
                    </h5>

                    <p class="product-text mb-2">
                        Price: Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="product-text mb-3">
                        Stock: {{ $product->stock }}
                    </p>

                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="cart-btn btn btn-sm w-100">
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <button type="button" class="out-stock-btn btn btn-sm w-100" disabled>
                            Out of Stock
                        </button>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="mb-5">
    <h2 class="weekly-title">
        All Cards Collection
    </h2>

    <p class="section-subtitle">
        Explore all available cards and add your favorite picks to the cart.
    </p>

    @if (isset($viewData["products"]) && count($viewData["products"]) > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-5 g-3">
        @foreach ($viewData["products"] as $product)
        <div class="col">
            <div class="card product-card mb-4">

                @if ($product->image)
                    <img 
                        src="{{ asset('img/'.$product->image) }}" 
                        class="product-img" 
                        alt="{{ $product->name }}"
                    >
                @else
                    <div class="product-img d-flex align-items-center justify-content-center">
                        No Image
                    </div>
                @endif

                <div class="card-body text-center">
                    <h5 class="product-name mb-2">
                        {{ $product->name }}
                    </h5>

                    <p class="product-text mb-2">
                        Price: Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="product-text mb-3">
                        Stock: {{ $product->stock }}
                    </p>

                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="cart-btn btn btn-sm w-100">
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <button type="button" class="out-stock-btn btn btn-sm w-100" disabled>
                            Out of Stock
                        </button>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-box">
        <h4>No cards available yet</h4>
        <p>MintyPulls collection will be updated soon.</p>
    </div>
    @endif
</div>

@endsection