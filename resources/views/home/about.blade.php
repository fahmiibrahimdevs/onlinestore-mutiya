@extends('layouts.app')

@section('title', 'About - MintyPulls')

@section('content')

<style>
    .about-hero {
        background:
            radial-gradient(circle at top left, rgba(255, 158, 199, 0.45), transparent 32%),
            radial-gradient(circle at bottom right, rgba(143, 214, 200, 0.45), transparent 35%),
            linear-gradient(135deg, #ffe6f2, #f3e5ff, #e8fff8);
        border-radius: 30px;
        padding: 65px 35px;
        text-align: center;
        box-shadow: 0 14px 35px rgba(92, 35, 141, 0.16);
        position: relative;
        overflow: hidden;
    }

    .about-hero::before {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 158, 199, 0.45);
        top: -35px;
        left: -35px;
    }

    .about-hero::after {
        content: "";
        position: absolute;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(143, 214, 200, 0.45);
        bottom: -50px;
        right: -45px;
    }

    .about-label {
        position: relative;
        z-index: 2;
        display: inline-block;
        background-color: rgba(255, 255, 255, 0.75);
        color: #5C238D;
        font-weight: 800;
        padding: 9px 18px;
        border-radius: 999px;
        margin-bottom: 18px;
        box-shadow: 0 8px 18px rgba(92, 35, 141, 0.12);
    }

    .about-title {
        position: relative;
        z-index: 2;
        font-size: 52px;
        font-weight: 900;
        color: #5C238D;
        margin-bottom: 16px;
    }

    .about-highlight {
        color: #ff7eb6;
    }

    .about-subtitle {
        position: relative;
        z-index: 2;
        font-size: 18px;
        color: #5C238D;
        max-width: 850px;
        margin: 0 auto;
        line-height: 1.8;
    }

    .pastel-banner {
        background: linear-gradient(135deg, rgba(255, 158, 199, 0.95), rgba(143, 214, 200, 0.95));
        border-radius: 28px;
        padding: 34px 28px;
        box-shadow: 0 14px 32px rgba(92, 35, 141, 0.16);
        margin-top: 45px;
        position: relative;
        overflow: hidden;
    }

    .pastel-banner::before {
        content: "MintyPulls";
        position: absolute;
        right: 25px;
        bottom: -8px;
        font-size: 58px;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.22);
    }

    .pastel-banner h2 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 10px;
        position: relative;
        z-index: 2;
    }

    .pastel-banner p {
        color: #5C238D;
        font-size: 17px;
        line-height: 1.7;
        max-width: 760px;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .section-title {
        color: #8FD6C8;
        font-weight: 900;
    }

    .section-subtitle {
        color: white;
        opacity: 0.95;
        margin-bottom: 30px;
    }

    .info-card {
        background: white;
        border-radius: 26px;
        padding: 30px 26px;
        height: 100%;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
        transition: 0.3s ease;
        border: 3px solid transparent;
    }

    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 38px rgba(92, 35, 141, 0.22);
        border-color: #ff9ec7;
    }

    .info-icon,
    .reason-icon {
        width: 64px;
        height: 64px;
        border-radius: 22px;
        background: linear-gradient(135deg, #ffe6f2, #e8fff8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 18px;
        box-shadow: 0 8px 18px rgba(92, 35, 141, 0.10);
    }

    .reason-icon {
        margin: 0 auto 16px auto;
        width: 58px;
        height: 58px;
        font-size: 28px;
    }

    .info-card h3 {
        color: #5C238D;
        font-weight: 900;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .info-card p {
        color: #5C238D;
        line-height: 1.75;
        margin-bottom: 0;
    }

    .reason-card {
        background: white;
        border-radius: 24px;
        padding: 26px 22px;
        text-align: center;
        height: 100%;
        box-shadow: 0 10px 25px rgba(92, 35, 141, 0.13);
        transition: 0.3s ease;
    }

    .reason-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 16px 34px rgba(92, 35, 141, 0.22);
    }

    .reason-card h5 {
        color: #5C238D;
        font-weight: 900;
    }

    .reason-card p {
        color: #5C238D;
        line-height: 1.6;
        margin-bottom: 0;
        font-size: 15px;
    }

    .minty-box {
        background: linear-gradient(135deg, #fff1f8, #ffffff);
        border-radius: 26px;
        padding: 32px;
        box-shadow: 0 12px 28px rgba(92, 35, 141, 0.14);
        height: 100%;
        border-left: 8px solid #ff9ec7;
    }

    .minty-box h3 {
        color: #5C238D;
        font-weight: 900;
        margin-bottom: 14px;
    }

    .minty-box p {
        color: #5C238D;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .cta-about {
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.35), transparent 30%),
            linear-gradient(135deg, #ff9ec7, #8FD6C8);
        border-radius: 30px;
        padding: 42px 28px;
        text-align: center;
        box-shadow: 0 16px 36px rgba(92, 35, 141, 0.18);
        margin-top: 55px;
    }

    .cta-about h2 {
        color: #5C238D;
        font-weight: 900;
        font-size: 34px;
    }

    .cta-about p {
        color: #5C238D;
        font-size: 17px;
        max-width: 760px;
        margin: 12px auto 24px auto;
        line-height: 1.7;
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
        .about-title {
            font-size: 38px;
        }

        .about-hero {
            padding: 48px 22px;
        }

        .pastel-banner::before {
            font-size: 40px;
        }
    }
</style>

<div class="container my-5">

    <div class="about-hero">

        <span class="about-label">
            About MintyPulls
        </span>

        <h1 class="about-title">
            A Cute Place for <span class="about-highlight">Pokémon Card Collectors</span>
        </h1>

        <p class="about-subtitle">
            MintyPulls is a pastel-themed Pokémon card marketplace made for collectors, trainers, and beginners who want to explore trading cards in a fun and simple way. We make collecting feel easier, prettier, and more exciting.
        </p>

    </div>

    <div class="pastel-banner">
        <h2>Collecting Cards Should Feel Fun</h2>

        <p>
            Not everyone knows where to start with Pokémon cards. That is why MintyPulls is designed to introduce TCG in a friendly way, while also helping collectors discover cute cards, rare pulls, and binder-worthy finds.
        </p>
    </div>

</div>

<div class="container my-5">

    <div class="row g-4">

        <div class="col-md-6">
            <div class="info-card">
                <div class="info-icon">🃏</div>

                <h3>What is TCG?</h3>

                <p>
                    TCG stands for Trading Card Game. It is a card game where people collect, trade, and use cards to play. Each card can have different artwork, rarity, abilities, and value. For many people, TCG is not only a game, but also a collecting hobby.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-card">
                <div class="info-icon">⚡</div>

                <h3>What are Pokémon Cards?</h3>

                <p>
                    Pokémon cards are collectible cards based on Pokémon characters. Some cards are loved because of the character, some because of the artwork, and others because they are rare. People collect them for playing, trading, display, or completing a personal binder.
                </p>
            </div>
        </div>

    </div>

</div>

<div class="container my-5">

    <div class="text-center">
        <h2 class="section-title mb-2">
            Why People Love Collecting
        </h2>

        <p class="section-subtitle">
            Pokémon cards can be personal, nostalgic, beautiful, and exciting to collect.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="reason-card">
                <div class="reason-icon">🎨</div>

                <h5>Beautiful Artwork</h5>

                <p>
                    Every card has its own visual style, making it feel like a mini collectible artwork.
                </p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="reason-card">
                <div class="reason-icon">💎</div>

                <h5>Rare Pulls</h5>

                <p>
                    Rare cards create the excitement of finding something special for your collection.
                </p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="reason-card">
                <div class="reason-icon">📚</div>

                <h5>Binder Goals</h5>

                <p>
                    Collectors can build binders based on favorite Pokémon, themes, colors, or card sets.
                </p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="reason-card">
                <div class="reason-icon">🤝</div>

                <h5>Trading Culture</h5>

                <p>
                    Cards can be shared, discussed, and traded with other collectors in the TCG community.
                </p>
            </div>
        </div>

    </div>

</div>

<div class="container my-5">

    <div class="text-center">
        <h2 class="section-title mb-2">
            Why Shop at MintyPulls?
        </h2>

        <p class="section-subtitle">
            We keep the experience simple, pretty, and beginner-friendly.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="minty-box">
                <h3>Pastel Shopping Experience</h3>

                <p>
                    MintyPulls uses a girly pastel look with soft colors, clean cards, and a modern layout so browsing feels calm and enjoyable.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="minty-box">
                <h3>Clear Product Details</h3>

                <p>
                    Each product is displayed with important information such as card image, name, price, and stock, so visitors can browse more confidently.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="minty-box">
                <h3>Beginner Friendly</h3>

                <p>
                    MintyPulls is made for both new visitors and collectors, so people who are new to TCG can still understand why the cards are interesting.
                </p>
            </div>
        </div>

    </div>

</div>

<div class="container my-5">

    <div class="cta-about">

        <h2>Ready to Start Your Collection?</h2>

        <p>
            Whether you are just curious or already building your binder, MintyPulls helps you discover cute, rare, and collector-ready Pokémon cards in one pastel marketplace.
        </p>

        <a href="{{ route('home.products') }}" class="minty-btn">
            Explore MintyPulls Cards
        </a>

    </div>

</div>

@endsection