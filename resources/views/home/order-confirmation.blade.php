@extends('layouts.app')

@section('title', 'Order Confirmation - MintyPulls')

@section('content')

<style>
    .confirmation-wrapper {
        max-width: 760px;
        margin: 50px auto;
        background:
            radial-gradient(circle at top left, rgba(255, 158, 199, 0.35), transparent 32%),
            radial-gradient(circle at bottom right, rgba(143, 214, 200, 0.35), transparent 35%),
            linear-gradient(135deg, #fff1f8, #e8fff8);
        border-radius: 32px;
        padding: 48px 34px;
        text-align: center;
        box-shadow: 0 18px 40px rgba(92, 35, 141, 0.18);
    }

    .success-badge {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        background-color: #8FD6C8;
        color: #5C238D;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 900;
        margin: 0 auto 22px auto;
        box-shadow: 0 12px 26px rgba(92, 35, 141, 0.18);
    }

    .confirmation-title {
        color: #5C238D;
        font-weight: 900;
        font-size: 42px;
        margin-bottom: 10px;
    }

    .confirmation-subtitle {
        color: #5C238D;
        font-size: 17px;
        font-weight: 600;
        max-width: 580px;
        margin: 0 auto 28px auto;
        line-height: 1.7;
    }

    .order-info-box {
        background-color: rgba(255, 255, 255, 0.75);
        border-radius: 24px;
        padding: 24px;
        margin: 28px auto;
        text-align: left;
        box-shadow: 0 10px 24px rgba(92, 35, 141, 0.10);
    }

    .order-row {
        display: flex;
        justify-content: space-between;
        gap: 18px;
        border-bottom: 1px solid rgba(92, 35, 141, 0.12);
        padding: 12px 0;
        color: #5C238D;
        font-weight: 700;
    }

    .order-row:last-child {
        border-bottom: none;
    }

    .order-label {
        color: #ff7eb6;
        font-weight: 900;
    }

    .order-value {
        text-align: right;
    }

    .continue-btn {
        background-color: #8FD6C8;
        color: #5C238D;
        font-weight: 900;
        border-radius: 16px;
        padding: 12px 28px;
        text-decoration: none;
        transition: 0.3s ease;
        display: inline-block;
    }

    .continue-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(111, 184, 170, 0.4);
    }

    .secondary-btn {
        background-color: white;
        color: #5C238D;
        font-weight: 900;
        border-radius: 16px;
        padding: 12px 28px;
        text-decoration: none;
        transition: 0.3s ease;
        display: inline-block;
        margin-left: 10px;
    }

    .secondary-btn:hover {
        background-color: #ff9ec7;
        color: white;
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .confirmation-title {
            font-size: 34px;
        }

        .order-row {
            flex-direction: column;
            gap: 4px;
        }

        .order-value {
            text-align: left;
        }

        .secondary-btn {
            margin-left: 0;
            margin-top: 10px;
        }
    }
</style>

<div class="confirmation-wrapper">

    <div class="success-badge">
        ✓
    </div>

    <h1 class="confirmation-title">
        Order Success!
    </h1>

    <p class="confirmation-subtitle">
        Thank you for shopping at MintyPulls. Your Pokémon card order has been placed successfully.
    </p>

    <div class="order-info-box">

        <div class="order-row">
            <span class="order-label">Order Number</span>
            <span class="order-value">
                {{ session('order_number', 'MP-ORDER') }}
            </span>
        </div>

        <div class="order-row">
            <span class="order-label">Total Items</span>
            <span class="order-value">
                {{ session('order_items', 0) }} item(s)
            </span>
        </div>

        <div class="order-row">
            <span class="order-label">Payment Method</span>
            <span class="order-value">
                {{ session('payment_method', 'Not selected') }}
            </span>
        </div>

        <div class="order-row">
            <span class="order-label">Total Payment</span>
            <span class="order-value">
                Rp {{ number_format(session('order_total', 0), 0, ',', '.') }}
            </span>
        </div>

        <div class="order-row">
            <span class="order-label">Status</span>
            <span class="order-value">
                Waiting for Payment
            </span>
        </div>

    </div>

    <a href="{{ route('home.products') }}" class="continue-btn">
        Continue Shopping
    </a>

    <a href="{{ route('home.index') }}" class="secondary-btn">
        Back to Home
    </a>

</div>

@endsection