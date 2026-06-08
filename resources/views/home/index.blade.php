@extends('layouts.app')

@section('title', 'Home - MintyPulls')

@section('content')

<style>
    .hero-section {
        background:
            radial-gradient(circle at top left, rgba(143, 214, 200, 0.45), transparent 32%),
            radial-gradient(circle at bottom right, rgba(248, 231, 246, 0.9), transparent 35%),
            linear-gradient(135deg, #F8E7F6, #E8FFF8);
        border-radius: 28px;
        padding: 65px 30px;
        box-shadow: 0 12px 35px rgba(92, 35, 141, 0.15);
        position: relative;
        overflow: hidden;
    }

    .hero-title { color: #5C238D; font-weight: 900; font-size: 54px; }
    .hero-highlight { color: #ff7eb6; }
    .hero-subtitle { color: #5C238D; font-size: 18px; max-width: 680px; margin: 15px auto; line-height: 1.7; }
    .hero-img { transition: 0.3s ease; filter: drop-shadow(0 12px 18px rgba(92,35,141,0.2)); border-radius: 24px; padding:10px; background-color: rgba(255,255,255,0.65); }
    .hero-img:hover { transform: translateY(-8px) rotate(-1deg) scale(1.03); }

    .minty-btn { background-color: #8FD6C8; color: #5c238d; font-weight: 800; border-radius: 16px; padding:12px 28px; text-decoration:none; transition:0.3s ease; display:inline-block; border:none; }
    .minty-btn:hover { background-color:#6FB8AA; color:white; transform:translateY(-3px); box-shadow:0 8px 18px rgba(111,184,170,0.4); }

    .outline-btn { color:#5c238d; border:2px solid #8FD6C8; font-weight:800; border-radius:16px; padding:10px 26px; text-decoration:none; display:inline-block; transition:0.3s ease; background-color: rgba(255,255,255,0.5);}
    .outline-btn:hover { background-color:#8FD6C8; color:#5c238d; transform:translateY(-3px); }

    .section-title { color: #8FD6C8; font-weight:900; }
    .section-subtitle { color: #ffffff; opacity:0.92; margin-bottom:30px; }

    .soft-badge { background-color:#8FD6C8; color:#5C238D; padding:8px 16px; border-radius:20px; font-weight:800; display:inline-block; margin:5px; box-shadow:0 6px 14px rgba(92,35,141,0.1); transition:0.25s ease; }
    .soft-badge:hover { background-color:#ff9ec7; color:white; transform:translateY(-3px); }

    /* Minty Drop Banner */
   .drop-banner {
    background:
        linear-gradient(rgba(255,255,255,0.5), rgba(255,255,255,0.5)),
        url('{{ asset("/img/rare-pulls.jpg") }}') no-repeat center center;
    background-size: cover;
    border-radius:28px; 
    padding:45px 35px; 
    box-shadow:0 14px 32px rgba(92,35,141,0.18);
    position: relative; 
    overflow: hidden; 
    text-align:center;
    margin: 25px 0;
}
    .drop-banner::before { content:""; position:absolute; inset:0; background-color: rgba(255,255,255,0.35); }
    .drop-content { position:relative; z-index:2; }
    .drop-label { background-color:white; color:#5C238D; font-weight:800; padding:8px 16px; border-radius:999px; display:inline-block; margin-bottom:14px; }
    .drop-title { color:#5C238D; font-weight:900; font-size:36px; }
    .drop-text { color:#5C238D; font-size:17px; max-width:620px; margin:12px auto 22px auto; }
</style>

<div class="container my-5">

    <!-- Hero Section -->
    <div class="hero-section text-center">
        <span class="soft-badge">Pokémon TCG Marketplace</span>

        <h1 class="hero-title mt-3">
            MintyPulls <br>
            <span class="hero-highlight">Cute Cards, Rare Pulls</span>
        </h1>

        <p class="hero-subtitle">
            Welcome to MintyPulls, a cute pastel card marketplace for collectors, trainers, and rare pull hunters.
        </p>

        <img src="{{ asset('/img/foto.jpg') }}" width="300" class="hero-img my-4" alt="MintyPulls Banner">

        <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
            <a href="{{ route('home.products') }}" class="minty-btn">
                Shop Cards ✨
            </a>
            <a href="{{ route('home.about') }}" class="outline-btn">
                About MintyPulls
            </a>
        </div>
    </div>

    <!-- Marquee / Running Text -->
    <div style="background-color: rgba(255,255,255,0.3); border-radius:12px; padding:10px; margin:25px 0;">
        <marquee behavior="scroll" direction="left" scrollamount="6" style="color:#5C238D; font-weight:700; font-size:18px;">
            ✨ New cards added weekly • Rare pulls available • Cute pastel TCG catalog • Minty fresh collection ✨
        </marquee>
    </div>

    <!-- Minty Drop Banner -->
    <div class="drop-banner">
        <div class="drop-content">
            <span class="drop-label">✨ Minty Drop</span>
            <h2 class="drop-title">Rare Pulls of the Week</h2>
            <p class="drop-text">
                Discover cute cards, shiny favorites, and collector-ready Pokémon TCG picks selected for this week’s MintyPulls collection.
            </p>
            <a href="{{ route('home.products') }}" class="minty-btn">
                Browse Weekly Picks
            </a>
        </div>
    </div>

</div>

<!-- The rest of Home page: New Arrivals, Collector Benefits, Promo Box remain unchanged -->
@endsection