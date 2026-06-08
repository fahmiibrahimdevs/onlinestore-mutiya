<!doctype html>
<html lang="en">
<head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MintyPulls')</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --minty-purple: #5C238D;
            --minty-mint: #8FD6C8;
            --minty-mint-dark: #6FB8AA;
            --minty-pink: #FF9EC7;
            --minty-purple-light: #9B5DE5;
        }

body {
    margin: 0;
    padding-top: 86px;
    min-height: 100vh;
    font-family: Arial, Helvetica, sans-serif;

    background:
        /* titik-titik agak besar */
        radial-gradient(circle, rgba(255, 255, 255, 0.22) 3px, transparent 4px),

        /* efek holographic */
        linear-gradient(
            115deg,
            rgba(255, 255, 255, 0.10) 0%,
            transparent 18%,
            rgba(143, 214, 200, 0.20) 35%,
            transparent 52%,
            rgba(255, 158, 199, 0.18) 72%,
            transparent 100%
        ),

        /* glow mint */
        radial-gradient(circle at top left, rgba(143, 214, 200, 0.28), transparent 32%),

        /* glow pink */
        radial-gradient(circle at bottom right, rgba(255, 158, 199, 0.24), transparent 35%),

        /* warna dasar ungu */
        linear-gradient(135deg, #9B5DE5, #7B2CBF);

    background-size:
        42px 42px,
        cover,
        cover,
        cover,
        cover;

    background-repeat:
        repeat,
        no-repeat,
        no-repeat,
        no-repeat,
        no-repeat;

    background-attachment: fixed;
}

        .minty-navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #FF9EC7;
            transition: background-color 0.3s ease, backdrop-filter 0.3s ease;
            box-shadow: 0 6px 20px rgba(92, 35, 141, 0.12);
        }

        .minty-navbar.navbar-scrolled {
            background-color: rgba(255, 158, 199, 0.5);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            box-shadow: 0 8px 22px rgba(92, 35, 141, 0.18);
        }

        .navbar-brand {
            color: white !important;
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 22px;
        }

        .navbar-brand span {
            color: var(--minty-purple);
            background-color: rgba(255, 255, 255, 0.55);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .nav-link {
            color: white !important;
            font-weight: 700;
            margin-left: 12px;
            transition: 0.25s ease;
            border-radius: 999px;
            padding: 8px 14px !important;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.35);
            color: var(--minty-purple) !important;
        }

        .admin-link {
            background-color: var(--minty-mint);
            color: var(--minty-purple) !important;
            border-radius: 999px;
            font-weight: 800;
            padding: 8px 16px !important;
        }

        .admin-link:hover {
            background-color: white;
            color: var(--minty-purple) !important;
        }

        .cart-link {
            background-color: rgba(255, 255, 255, 0.45);
            color: var(--minty-purple) !important;
            border-radius: 999px;
            font-weight: 900;
            padding: 8px 16px !important;
            position: relative;
            margin-left: 16px;
        }

        .cart-link:hover {
            background-color: white;
            color: var(--minty-purple) !important;
        }

        .cart-badge {
            background-color: #8FD6C8;
            color: #5C238D;
            border-radius: 999px;
            padding: 2px 7px;
            font-size: 12px;
            font-weight: 900;
            position: absolute;
            top: -6px;
            right: -8px;
        }

        .navbar-toggler {
            border: none;
            background-color: rgba(255, 255, 255, 0.45);
            border-radius: 12px;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        main {
            min-height: calc(100vh - 160px);
        }

        .page-content {
            padding-top: 10px;
        }

        .minty-footer {
            background-color: #FF9EC7;
            color: white;
            text-align: center;
            padding: 18px 12px;
            margin-top: 60px;
            box-shadow: 0 -6px 20px rgba(92, 35, 141, 0.12);
        }

        .minty-footer small {
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background-color: rgba(255, 255, 255, 0.25);
                border-radius: 18px;
                padding: 15px;
                margin-top: 12px;
            }

            .nav-link {
                margin-left: 0;
                margin-bottom: 8px;
            }

            .cart-link {
                margin-left: 0;
                width: fit-content;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg minty-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home.index') }}">
            <span>MintyPulls</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mintyNavbar"
            aria-controls="mintyNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span style="font-size:24px;color:#5C238D;">☰</span>
        </button>

        <div class="collapse navbar-collapse" id="mintyNavbar">
            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link" href="{{ route('home.index') }}">Home</a>
                <a class="nav-link" href="{{ route('home.products') }}">Products</a>
                <a class="nav-link" href="{{ route('home.about') }}">About</a>
                <a class="nav-link" href="{{ route('home.contact') }}">Contact</a>

                @php
                    $cart = session()->get('cart', []);
                    $cartCount = 0;

                    foreach ($cart as $item) {
                        $cartCount += $item['quantity'];
                    }
                @endphp

                <a class="nav-link cart-link" href="{{ route('cart.index') }}">
                    🛒
                    @if ($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                @if (session()->has('admin_logged_in'))
                    <a class="nav-link admin-link" href="{{ route('admin.products') }}">Admin</a>

                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link admin-link border-0">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="nav-link admin-link" href="{{ route('admin.login') }}">Admin</a>
                @endif

            </div>
        </div>

    </div>
</nav>

<main class="page-content">
    <div class="container my-4">
        @yield('content')
    </div>
</main>

<footer class="minty-footer">
    <small>
        MintyPulls • Catch Your Favorite Cards 🔥💧⚡🌿✨
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.minty-navbar');

        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
</script>

</body>
</html>