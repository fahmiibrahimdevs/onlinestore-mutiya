@extends('layouts.app')

@section('title', 'Cart - MintyPulls')

@section('content')

<style>
    .cart-title {
        color: #8FD6C8;
        font-weight: 900;
        font-size: 42px;
        text-align: center;
        margin-bottom: 10px;
    }

    .cart-subtitle {
        color: white;
        text-align: center;
        font-weight: 600;
        margin-bottom: 35px;
    }

    .cart-card {
        background-color: white;
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
        margin-bottom: 18px;
        transition: 0.3s ease;
    }

    .cart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(92, 35, 141, 0.22);
    }

    .cart-img {
        width: 105px;
        height: 145px;
        object-fit: contain;
        border-radius: 16px;
        background-color: #fff7fd;
        padding: 8px;
    }

    .cart-name {
        color: #5C238D;
        font-weight: 900;
    }

    .cart-text {
        color: #5C238D;
        font-weight: 600;
    }

    .qty-input {
        border-radius: 14px;
        border: 2px solid #8FD6C8;
        color: #5C238D;
        font-weight: 800;
        text-align: center;
    }

    .minty-btn {
        background-color: #8FD6C8;
        color: #5c238d;
        font-weight: 800;
        border-radius: 14px;
        padding: 10px 18px;
        border: none;
        transition: 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .minty-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-2px);
    }

    .remove-btn {
        background-color: #ff7474;
        color: white;
        font-weight: 800;
        border-radius: 14px;
        padding: 10px 18px;
        border: none;
        transition: 0.3s ease;
    }

    .remove-btn:hover {
        background-color: #ff4f4f;
        transform: translateY(-2px);
    }

    .checkout-box {
        background: linear-gradient(135deg, #ff9ec7, #8FD6C8);
        border-radius: 26px;
        padding: 28px;
        box-shadow: 0 14px 32px rgba(92, 35, 141, 0.16);
        margin-top: 28px;
    }

    .checkout-box h3 {
        color: #5C238D;
        font-weight: 900;
    }

    .payment-select {
        border-radius: 14px;
        padding: 12px;
        border: none;
        color: #5C238D;
        font-weight: 700;
    }

    .empty-box {
        background-color: white;
        border-radius: 24px;
        padding: 40px 25px;
        text-align: center;
        color: #5C238D;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
    }

    .reward-box {
    background: linear-gradient(135deg, #ffffff, #fff0f7);
    border-radius: 28px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 16px 38px rgba(92, 35, 141, 0.22);
    text-align: center;
    position: relative;
    overflow: hidden;
    }

    .reward-box::before {
        content: "✨ ✨ ✨ ✨ ✨";
        position: absolute;
        top: 14px;
        left: 0;
        width: 100%;
        color: #ff9ec7;
        font-size: 26px;
        animation: sparkleMove 2s infinite alternate ease-in-out;
    }

    .reward-title {
        color: #5C238D;
        font-weight: 900;
        font-size: 34px;
        margin-top: 20px;
    }

    .reward-subtitle {
        color: #5C238D;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .reward-stage {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 18px;
        margin-top: 22px;
    }

    .reward-card {
        width: 155px;
        background: linear-gradient(135deg, #8FD6C8, #ff9ec7);
        border-radius: 22px;
        padding: 10px;
        box-shadow: 0 12px 24px rgba(92, 35, 141, 0.25);
        animation: cardReward 0.9s ease both;
        animation-delay: calc(var(--i) * 0.18s);
        transform-style: preserve-3d;
    }

    .reward-card img {
        width: 100%;
        height: 190px;
        object-fit: contain;
        background-color: #fff7fd;
        border-radius: 16px;
        padding: 8px;
    }

    .reward-card-name {
        color: #5C238D;
        font-weight: 900;
        font-size: 14px;
        margin-top: 8px;
        margin-bottom: 2px;
    }

    .reward-card-info {
        color: #5C238D;
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 0;
    }

    .reward-total {
        background-color: #5C238D;
        color: white;
        display: inline-block;
        padding: 10px 18px;
        border-radius: 18px;
        font-weight: 900;
        margin-top: 22px;
    }

    @keyframes cardReward {
        0% {
            opacity: 0;
            transform: translateY(60px) rotateY(90deg) scale(0.7);
        }

        60% {
            opacity: 1;
            transform: translateY(-12px) rotateY(-10deg) scale(1.08);
        }

        100% {
            opacity: 1;
            transform: translateY(0) rotateY(0) scale(1);
        }
    }

    @keyframes sparkleMove {
        from {
            transform: translateY(0);
            opacity: 0.6;
        }

        to {
            transform: translateY(8px);
            opacity: 1;
        }
    }
</style>

<div class="container my-5">

    <h1 class="cart-title">Your Cart</h1>
    <p class="cart-subtitle">Review your selected Pokémon cards before checkout.</p>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius: 16px; font-weight: 700; color: #5C238D; background-color: #8FD6C8; border: none;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" style="border-radius: 16px; font-weight: 700; border: none;">
            {{ session('error') }}
        </div>
    @endif

    @if (session('checkout_success'))
        <div class="alert alert-success" style="border-radius: 16px; font-weight: 700; color: #5C238D; background-color: #ff9ec7; border: none;">
            {{ session('checkout_success') }}
        </div>
    @endif

    @if (session('purchased_items'))
        <div class="reward-box">

            <h2 class="reward-title">Your Pull Rewards!</h2>
            <p class="reward-subtitle">
                Payment: {{ session('payment_method') }} <br>
                Here are the cards you successfully checked out.
            </p>

            <div class="reward-stage">
                @foreach (session('purchased_items') as $item)
                    <div class="reward-card" style="--i: {{ $loop->index }}">

                        @if ($item["image"])
                            <img src="{{ asset('img/' . $item["image"]) }}" alt="{{ $item["name"] }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                style="height:190px; background:#fff7fd; border-radius:16px; color:#5C238D; font-weight:900;">
                                No Image
                            </div>
                        @endif

                        <p class="reward-card-name">{{ $item["name"] }}</p>
                        <p class="reward-card-info">Qty: x{{ $item["quantity"] }}</p>
                        <p class="reward-card-info">
                            Rp {{ number_format($item["subtotal"], 0, ',', '.') }}
                        </p>

                    </div>
                @endforeach
            </div>

            <div class="reward-total">
                Total: Rp {{ number_format(session('order_total'), 0, ',', '.') }}
            </div>

        </div>
    @endif
        
    @if (count($viewData["cart"]) > 0)

        @php
            $total = 0;
        @endphp

        @foreach ($viewData["cart"] as $id => $item)

            @php
                $subtotal = $item["price"] * $item["quantity"];
                $total += $subtotal;
            @endphp

            <div class="cart-card">

                <div class="row align-items-center g-3">

                    <div class="col-md-2 text-center">
                        @if ($item["image"])
                            <img src="{{ asset('img/' . $item["image"]) }}" class="cart-img" alt="{{ $item["name"] }}">
                        @else
                            <div class="cart-img d-flex align-items-center justify-content-center">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <h5 class="cart-name">{{ $item["name"] }}</h5>
                        <p class="cart-text mb-1">Price: Rp {{ number_format($item["price"], 0, ',', '.') }}</p>
                        <p class="cart-text mb-1">Stock: {{ $item["stock"] }}</p>
                        <p class="cart-text mb-0">Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    </div>

                    <div class="col-md-3">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-2">
                            @csrf

                            <input 
                                type="number" 
                                name="quantity" 
                                value="{{ $item["quantity"] }}" 
                                min="1" 
                                max="{{ $item["stock"] }}" 
                                class="form-control qty-input"
                            >

                            <button type="submit" class="minty-btn">
                                Update
                            </button>
                        </form>
                    </div>

                    <div class="col-md-3 text-md-end">
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf

                            <button type="submit" class="remove-btn">
                                Remove
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        @endforeach

        <div class="checkout-box">

            <h3>Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>

            <form action="{{ route('cart.checkout') }}" method="POST" class="mt-3">
                @csrf

                <label class="form-label" style="color:#5C238D; font-weight:800;">
                    Choose Payment Method
                </label>

                <select name="payment_method" class="form-control payment-select mb-3" required>
                    <option value="">Select payment method</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="E-Wallet">E-Wallet</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>

                <button type="submit" class="minty-btn">
                    Checkout Now
                </button>
            </form>

        </div>

    @else

        <div class="empty-box">
            <h4 style="font-weight:900;">Your cart is empty</h4>
            <p>Start adding your favorite Pokémon cards to your cart.</p>

            <a href="{{ route('home.products') }}" class="minty-btn mt-2">
                Browse Cards
            </a>
        </div>

    @endif

</div>

@endsection