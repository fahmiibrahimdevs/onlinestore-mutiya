@extends('layouts.app')

@section('title', 'Admin Login - MintyPulls')

@section('content')

<style>
    .login-wrapper {
        max-width: 460px;
        margin: 70px auto;
        background:
            radial-gradient(circle at top left, rgba(255, 158, 199, 0.35), transparent 30%),
            linear-gradient(135deg, #fff1f8, #e8fff8);
        border-radius: 30px;
        padding: 38px;
        box-shadow: 0 16px 36px rgba(92, 35, 141, 0.18);
    }

    .login-title {
        color: #5C238D;
        font-weight: 900;
        text-align: center;
        margin-bottom: 8px;
    }

    .login-subtitle {
        color: #5C238D;
        text-align: center;
        font-weight: 600;
        margin-bottom: 28px;
    }

    .form-label {
        color: #5C238D;
        font-weight: 800;
    }

    .form-control {
        border-radius: 16px;
        border: none;
        padding: 12px 16px;
        box-shadow: 0 8px 18px rgba(92, 35, 141, 0.10);
    }

    .form-control:focus {
        box-shadow: 0 0 0 4px rgba(143, 214, 200, 0.35);
        border: none;
    }

    .login-btn {
        background-color: #8FD6C8;
        color: #5C238D;
        font-weight: 900;
        border-radius: 16px;
        padding: 12px;
        width: 100%;
        border: none;
        transition: 0.3s ease;
    }

    .login-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="login-wrapper">

    <h1 class="login-title">Admin Login</h1>

    <p class="login-subtitle">
        Sign in to manage MintyPulls products.
    </p>

    @if (session('error'))
        <div class="alert alert-danger" style="border-radius: 16px; font-weight: 700;">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" style="border-radius: 16px; font-weight: 700; color:#5C238D; background-color:#8FD6C8; border:none;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter admin username" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter admin password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>
    </form>

</div>

@endsection