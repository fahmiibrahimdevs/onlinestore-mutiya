@extends('layouts.app')

@section('title', 'Contact - MintyPulls')

@section('content')

<style>
    .contact-hero {
        background:
            radial-gradient(circle at top left, rgba(255, 158, 199, 0.45), transparent 32%),
            radial-gradient(circle at bottom right, rgba(143, 214, 200, 0.45), transparent 35%),
            linear-gradient(135deg, #ffe6f2, #f3e5ff, #e8fff8);
        border-radius: 30px;
        padding: 60px 35px;
        text-align: center;
        box-shadow: 0 14px 35px rgba(92, 35, 141, 0.16);
        position: relative;
        overflow: hidden;
    }

    .contact-title {
        color: #5C238D;
        font-weight: 900;
        font-size: 52px;
        margin-bottom: 14px;
    }

    .contact-highlight {
        color: #ff7eb6;
    }

    .contact-subtitle {
        color: #5C238D;
        font-size: 18px;
        max-width: 780px;
        margin: 0 auto;
        line-height: 1.7;
    }

    .section-title {
        color: #8FD6C8;
        font-weight: 900;
        text-shadow:
            0 4px 10px rgba(92, 35, 141, 0.65),
            0 0 18px rgba(143, 214, 200, 0.45);
    }

    .section-subtitle {
        color: white;
        opacity: 0.95;
        margin-bottom: 30px;
        font-weight: 700;
        text-shadow:
            0 3px 8px rgba(92, 35, 141, 0.65),
            0 0 12px rgba(255, 255, 255, 0.25);
    }

    .shop-card {
        background: white;
        border-radius: 28px;
        padding: 34px;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
        border-left: 8px solid #ff9ec7;
        height: 100%;
        transition: 0.3s ease;
    }

    .shop-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(92, 35, 141, 0.22);
    }

    .shop-card h3 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 18px;
    }

    .contact-item {
        background: linear-gradient(135deg, #fff1f8, #ffffff);
        border-radius: 18px;
        padding: 16px 18px;
        margin-bottom: 14px;
        color: #5C238D;
        font-weight: 700;
    }

    .contact-label {
        display: block;
        color: #ff7eb6;
        font-size: 14px;
        font-weight: 900;
        margin-bottom: 4px;
    }

    .creator-card {
        background:
            linear-gradient(
                125deg,
                #ffffff 0%,
                #f2f2f5 25%,
                #ffffff 45%,
                #e8eef0 65%,
                #ffffff 100%
            );
        border-radius: 28px;
        padding: 34px 28px;
        text-align: center;
        height: 100%;
        min-height: 330px;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
        transition: 0.3s ease;
        border: 3px solid rgba(143, 214, 200, 0.75);
        position: relative;
        overflow: hidden;
    }

    .creator-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                115deg,
                transparent 0%,
                rgba(143, 214, 200, 0.18) 25%,
                rgba(255, 158, 199, 0.20) 48%,
                rgba(255, 255, 255, 0.35) 60%,
                transparent 90%
            );
        opacity: 0.85;
        pointer-events: none;
    }

    .creator-card > * {
        position: relative;
        z-index: 1;
    }

    .creator-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 38px rgba(92, 35, 141, 0.22);
    }

    .creator-card.pink-border {
        border-color: #ff9ec7;
    }

    .creator-photo {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 18px auto;
        display: block;
        border: 5px solid rgba(143, 214, 200, 0.85);
        box-shadow:
            0 10px 22px rgba(92, 35, 141, 0.18),
            0 0 22px rgba(255, 158, 199, 0.35);
        background-color: #fff;
    }

    .creator-card.pink-border .creator-photo {
        border-color: rgba(255, 158, 199, 0.9);
    }

    .creator-card h4 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 8px;
        font-size: 28px;
        text-shadow: 0 2px 5px rgba(255, 255, 255, 0.7);
    }

    .creator-role {
        color: #ff7eb6;
        font-weight: 900;
        margin-bottom: 14px;
        font-size: 18px;
    }

    .creator-card p {
        color: #5C238D;
        line-height: 1.6;
        margin-bottom: 0;
        font-size: 16px;
    }

    .message-box {
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.35), transparent 30%),
            linear-gradient(135deg, #ff9ec7, #8FD6C8);
        border-radius: 30px;
        padding: 38px 28px;
        box-shadow: 0 16px 36px rgba(92, 35, 141, 0.18);
    }

    .message-box h3 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 18px;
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

    .minty-btn {
        background-color: #8FD6C8;
        color: #5c238d;
        font-weight: 800;
        border-radius: 16px;
        padding: 12px 28px;
        text-decoration: none;
        transition: 0.3s ease;
        display: inline-block;
        border: none;
    }

    .minty-btn:hover {
        background-color: #6FB8AA;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(111, 184, 170, 0.4);
    }

    @media (max-width: 768px) {
        .contact-title {
            font-size: 38px;
        }

        .contact-hero {
            padding: 45px 22px;
        }

        .creator-card {
            min-height: auto;
        }

        .creator-card h4 {
            font-size: 24px;
        }

        .creator-photo {
            width: 105px;
            height: 105px;
        }
    }
</style>

<div class="container my-5">

    <div class="contact-hero">

        <h1 class="contact-title">
            Contact <span class="contact-highlight">MintyPulls</span>
        </h1>

        <p class="contact-subtitle">
            Have questions about our Pokémon card collection, stock availability, or special card requests? 
            You can reach the MintyPulls shop or get to know the creators behind this store.
        </p>

    </div>

</div>

<div class="container my-5">

    <div class="text-center">
        <h2 class="section-title mb-2">
            Shop Contact
        </h2>

        <p class="section-subtitle">
            Official contact information for MintyPulls store.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="shop-card">

                <h3>MintyPulls Store</h3>

                <div class="contact-item">
                    <span class="contact-label">Email</span>
                    mintypulls.store@gmail.com
                </div>

                <div class="contact-item">
                    <span class="contact-label">Instagram</span>
                    @mintypulls.tcg
                </div>

                <div class="contact-item">
                    <span class="contact-label">Location</span>
                    Indonesia
                </div>

                <div class="contact-item">
                    <span class="contact-label">Open Hours</span>
                    Monday - Saturday, 10.00 - 20.00
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="shop-card">

                <h3>Need Help?</h3>

                <div class="contact-item">
                    <span class="contact-label">Product Questions</span>
                    Ask about card price, stock, image, or availability.
                </div>

                <div class="contact-item">
                    <span class="contact-label">Special Request</span>
                    Looking for a specific Pokémon card? Contact us and we will help check the collection.
                </div>

                <div class="contact-item">
                    <span class="contact-label">Admin Support</span>
                    Product data is managed through the admin page to keep the catalog updated.
                </div>

            </div>
        </div>

    </div>

</div>

<div class="container my-5">

    <div class="text-center">
        <h2 class="section-title mb-2">
            Store Creators
        </h2>

        <p class="section-subtitle">
            The people behind the MintyPulls website project.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="creator-card">

                <img 
                    src="{{ asset('img/riani.png') }}" 
                    alt="Riani Rahmadhani" 
                    class="creator-photo"
                >

                <h4>Riani Rahmadhani</h4>

                <div class="creator-role">
                    Front-End & Interface Designer
                </div>

                <p>
                    Responsible for designing the visual appearance of MintyPulls, including layout, colors, product cards, and user-friendly pages.
                </p>

            </div>
        </div>

        <div class="col-md-6">
            <div class="creator-card pink-border">

                <img 
                    src="{{ asset('img/mutiya.png') }}" 
                    alt="Mutiya Laila Fitri" 
                    class="creator-photo"
                >

                <h4>Mutiya Laila Fitri</h4>

                <div class="creator-role">
                    Back-End & Database Developer
                </div>

                <p>
                    Responsible for developing the product management system, database connection, CRUD features, and data handling in Laravel.
                </p>

            </div>
        </div>

    </div>

</div>

<div class="container my-5">

    <div class="message-box">

        <h3 class="text-center">
            Send Us a Message
        </h3>

        <form>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Your Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Your Email</label>
                    <input type="email" class="form-control" placeholder="Enter your email">
                </div>

                <div class="col-12">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="5" placeholder="Write your message here"></textarea>
                </div>

                <div class="col-12 text-center mt-3">
                    <button type="button" class="minty-btn">
                        Send Message
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

@endsection