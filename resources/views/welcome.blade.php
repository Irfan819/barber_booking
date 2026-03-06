<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrimTime Barbershop</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- 1. RESET CSS (Supaya kemas di semua browser) --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: #1a1a1a;
            color: #fff;
            overflow-x: hidden;
        }

        /* --- 2. HEADER / NAVBAR STYLE --- */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 80px; /* Jarak kiri kanan */
            background: #000;   /* Background Hitam */
            display: flex;      /* PENTING: Ini buat dia melintang */
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid #333;
        }

        /* Logo Style */
        .logo {
            font-size: 1.8rem;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .logo span {
            color: #eebf00; /* Warna Emas */
        }

        /* Menu Links (Tengah) */
        .navbar-links {
            display: flex; /* PENTING: List menu jadi melintang */
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .navbar-links li a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-links li a:hover {
            color: #eebf00;
        }

        /* --- 3. PROFILE AVATAR BULAT (Design Special) --- */
        .profile-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            background-color: #eebf00; /* Warna Emas */
            color: #000;
            border-radius: 50%; /* Bulat penuh */
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            text-decoration: none;
            border: 2px solid #fff;
            transition: transform 0.3s;
        }

        .profile-avatar:hover {
            transform: scale(1.1); /* Besar sikit bila hover */
        }

        /* Butang Logout (Icon Pintu) */
        .logout-btn {
            background: none;
            border: none;
            color: #aaa;
            font-size: 1.2rem;
            cursor: pointer;
            transition: color 0.3s;
        }
        .logout-btn:hover {
            color: #ff4d4d; /* Merah bila nak logout */
        }

        /* --- 4. BUTTON BOOK NOW --- */
        .book-btn {
            padding: 10px 25px;
            background-color: #eebf00;
            color: #000 !important;
            border-radius: 25px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .book-btn:hover {
            background-color: #fff;
            color: #000;
            transform: scale(1.05);
        }

        /* Hamburger Menu (Untuk Mobile - hiasan dulu) */
        .toggle_btn {
            display: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* --- 5. HERO SECTION (Isi Kandungan Utama) --- */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            /* Placeholder Background Image */
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1953&q=80');
            background-size: cover;
            background-position: center;
            padding-top: 80px; /* Elak tertutup navbar */
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        .hero h1 span {
            color: #eebf00;
        }
        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin-bottom: 30px;
            color: #ccc;
        }

        /* Responsive (Kalau skrin kecil) */
        @media (max-width: 768px) {
            .navbar-links {
                display: none; /* Sorok menu di mobile (buat masa ni) */
            }
            .toggle_btn {
                display: block;
            }
            header {
                padding: 20px;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <a href="#" class="logo">Trim<span>Time</span></a>

        <ul class="navbar-links">
            

            @if (Route::has('login'))
                @auth
                    <li class="profile-container">
                        <a href="{{ url('/home') }}" class="profile-avatar" title="Logged in as {{ Auth::user()->name }}">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </a>
                        
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="logout-btn" title="Logout">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Log In</a></li>
                @endauth
            @endif

            <li><a href="{{ route('login') }}" class="book-btn">Get Started</a></li>
        </ul>

        <div class="toggle_btn">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <section class="hero" id="home">
        <h1>Welcome to Trim<span>Time</span></h1>
        <p>Experience the best haircut and grooming services in town. Professional barbers, premium environment.</p>
        <a href="{{ route('home') }}" class="book-btn">Get Started</a>
    </section>

</body>
</html>

