<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <title>TrimTime System</title>

    <style>
        .profile-circle {
            width: 35px;
            height: 35px;
            background-color: #eebf00; /* Warna Emas */
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            text-decoration: none;
            margin-left: 10px;
            border: 2px solid #fff;
        }
        .logout-icon-btn {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            margin-left: 10px;
            font-size: 1.1rem;
        }
        .logout-icon-btn:hover { color: red; }
        .auth-container { display: flex; align-items: center; }
    </style>
</head>
<body>

    @if($notify)
<div style="background:#AF6D1D; padding:15px; text-align:center; font-weight:600;">
    ⏰ Your appointment is starting soon. Please get ready!
</div>
@endif

    <header>
        <div class="navbar">
            <div class="logo"><a href="#hero">TrimTime</a></div>
            <ul class="links">
                <li><a href="#hero">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#team">Team</a></li>
                
                <li><a href="#about">About</a></li>

                @auth
                    <li class="auth-container">
                        <a href="{{ route('profile') }}" class="profile-circle" title="{{ Auth::user()->name }}">
                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="logout-icon-btn">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Log In</a></li>
                @endauth
                </ul>
            <a href="{{ route('booking.services') }}" class="book-btn">
                Book Now
            </a>

            <div class="toggle_btn">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>

        <div class="dropdown_menu">
            <li><a href="#hero">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#team">Team</a></li>
            <li><a href="#review">Review</a></li>
            <li><a href="#about">About</a></li>
            
            @auth
                <li><span style="color:#eebf00; font-weight:bold;">Hi, {{ Auth::user()->name }}</span></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="background:none; border:none; color:red; font-size:1rem;">Logout</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">Log In</a></li>
            @endauth
            <li><a href="{{ route('booking.services') }}" class="book-btn">
                Book Now
            </a>
            </li>
        </div>
    </header>

    <main>
        <section id="hero">
            <h1>Home</h1>
            
            <div class="gallery-wrapper">
                <div class="gallery-container" id="scrollContainer">
                    <a href="#about" class="gallery-item item-large">
                        <img src="image/kedai/kedai1.avif" alt="Main Interior">
                        
                    </a>
                    <a href="#services" class="gallery-item item-small">
                        <img src="image/kedai/kedai2.avif" alt="Services">
                        
                    </a>
                    <a href="#team" class="gallery-item item-small">
                        <img src="image/kedai/kedai3.avif" alt="Our Team">
                        
                    </a>
                </div>
                
                <div class="dots-container">
                    <span class="dot active"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                </div>
            </div>
        </section>

        <section id="services">
            <h2>Our Services</h2>
            
            <div class="tabs-container">
                <button class="tab-btn active" onclick="openTab(event, 'haircut')">Haircut</button>
                <button class="tab-btn" onclick="openTab(event, 'perming')">Perming & Treatment</button>
                <button class="tab-btn" onclick="openTab(event, 'colour')">Hair Colour</button>
            </div>
        
            <div id="haircut" class="tab-content active">
                <div class="service-list">
                    
                    <div class="service-item">
                        <div class="service-left">
                            <h3>Adult's Haircut</h3>
                            <span class="duration">45 mins</span>
                            <span class="price">from RM 25</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Student's Haircut</h3>
                            <span class="duration">40 mins</span>
                            <span class="price">from RM 20</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Kid's Haircut</h3>
                            <span class="duration">30 mins</span>
                            <span class="price">from RM 10</span>
                        </div>
                        
                    </div>
 
                </div>
            </div>
                    
            <div id="perming" class="tab-content">
                <div class="service-list">
                    
                    <div class="service-item">
                        <div class="service-left">
                            <h3>Down Perm</h3>
                            <span class="duration">45-60 mins</span>
                            <span class="price">from RM 80</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Korean Texture Perm</h3>
                            <span class="duration">120 mins</span>
                            <span class="price">from RM 130</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Keratin Repair</h3>
                            <span class="duration">90 mins</span>
                            <span class="price">from RM 190</span>
                        </div>
                        
                    </div>
 
                </div>
            </div>
        
            <div id="colour" class="tab-content">
               <div class="service-list">
                    
                    <div class="service-item">
                        <div class="service-left">
                            <h3>Dark Brown</h3>
                            <span class="duration">60 mins</span>
                            <span class="price">from RM 80</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Fashion Color (No Bleach)</h3>
                            <span class="duration">90 mins</span>
                            <span class="price">from RM 100</span>
                        </div>
                        
                    </div>

                    <div class="service-item">
                        <div class="service-left">
                            <h3>Premium Ash (Bleach)</h3>
                            <span class="duration">180 mins</span>
                            <span class="price">from RM 200</span>
                        </div>
                        
                    </div>
 
                </div>
            </div>
        </section>

        <section id="team">
            <h2>Team</h2>
            
            <div class="team-container">
                
                <div class="team-member">
                    <div class="img-wrapper">
                        <img src="image/staff/staff1.jpg" alt="Barber 1">
                        <div class="rating">
                            4.9 <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <h3>Aiman</h3>
                </div>

                <div class="team-member">
                    <div class="img-wrapper">
                        <img src="image/staff/staff2.png" alt="Barber 2">
                        <div class="rating">
                            5.0 <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <h3>Hakim</h3>
                </div>

                <div class="team-member">
                    <div class="img-wrapper">
                        <img src="image/staff/staff3.png" alt="Barber 3">
                        <div class="rating">
                            4.8 <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <h3>Kamarul</h3>
                </div>

                <div class="team-member">
                    <div class="img-wrapper">
                        <img src="image/staff/staff4.jpeg" alt="Barber 4">
                        <div class="rating">
                            4.9 <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <h3>Zack</h3>
                </div>

            </div>
        </section>

       

       <section id="about">
            <h2>About Us</h2>
            
            <div class="about-container">
                
                <div class="about-text-area">
                    <h3>TrimTime Barber & Studio</h3>
                    <p>
                        TrimTime is dedicated to delivering the finest in men's grooming and hair design. 
                        We blend traditional barbering techniques with modern styling to provide an unmatched experience.
                    </p>
                    <p>
                        With a team of highly skilled stylists, we offer a space where you can relax 
                        and walk out looking your absolute best. From classic cuts to trending fades and premium treatments, 
                        TrimTime is your destination for excellence.
                    </p>
                    
                    <div class="location-details">
                        <h4>Visit Us</h4>
                        <p class="address">
                            <i class="fa-solid fa-location-dot"></i>
                            1-1, Jalan TrimTime, Taman Barber,<br> 
                            53300 Kuala Lumpur, Malaysia.
                        </p>
                        <p class="phone">
                            <i class="fa-solid fa-phone"></i>
                            +60 12-345 6789
                        </p>
                        <a href="#booking" class="action_btn" style="margin-top:15px; display:inline-block;">Book Appointment</a>
                    </div>
                </div>

                <div class="about-info-area">
                    
                    <div class="opening-times-card">
                        <h3>Opening Times</h3>
                        <ul>
                            <li>
                                <span class="day"><span class="dot-status"></span> Monday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day"><span class="dot-status"></span> Tuesday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day"><span class="dot-status"></span> Wednesday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day"><span class="dot-status"></span> Thursday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day"><span class="dot-status"></span> Friday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day"><span class="dot-status"></span> Saturday</span>
                                <span class="time">10:00 am – 8:00 pm</span>
                            </li>
                            <li>
                                <span class="day" style="color: #aaa;"><span class="dot-status closed"></span> Sunday</span>
                                <span class="time">Closed</span>
                            </li>
                        </ul>
                    </div>

                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.795074218765!2d101.65485431475736!3d3.166416997694084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc485f90f23fbd%3A0x6b802613768e4922!2s1%20Mont%20Kiara!5e0!3m2!1sen!2smy!4v1676611234567!5m2!1sen!2smy" 
                            width="100%" 
                            height="250" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <script>
        // 1. Script Mobile Menu
        const toggleBtn = document.querySelector('.toggle_btn');
        const toggleBtnIcon = document.querySelector('.toggle_btn i');
        const dropDownMenu = document.querySelector('.dropdown_menu');

        toggleBtn.onclick = function () {
            dropDownMenu.classList.toggle('open');
            const isOpen = dropDownMenu.classList.contains('open');
            toggleBtnIcon.classList = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
        }

        // 2. Script Tab Services
        function openTab(evt, serviceName) {
            var i, tabContent, tabBtn;
            tabContent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabContent.length; i++) {
                tabContent[i].style.display = "none";
                tabContent[i].classList.remove("active");
            }
            tabBtn = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tabBtn.length; i++) {
                tabBtn[i].className = tabBtn[i].className.replace(" active", "");
            }
            document.getElementById(serviceName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // 3. Script Slider Dots
        const container = document.getElementById('scrollContainer');
        const dots = document.querySelectorAll('.dot');
        if(container){
            container.addEventListener('scroll', () => {
                const scrollLeft = container.scrollLeft;
                const width = container.offsetWidth;
                const index = Math.round(scrollLeft / width);
                dots.forEach((dot, i) => {
                    if (i === index) dot.classList.add('active');
                    else dot.classList.remove('active');
                });
            });
        }
    </script>

    <footer>
        <div class="footer-container">
            
            <div class="footer-col">
                <h3 class="footer-logo">TrimTime</h3>
                <p>The finest grooming experience.</p>
                
                <div class="app-btn-box">
                    <button class="get-app-btn">
                        <i class="fa-brands fa-apple"></i> 
                        <i class="fa-brands fa-google-play"></i>
                        <span>Get the app</span>
                    </button>
                </div>
            </div>

            

            <div class="footer-col">
                <h4>Support & Legal</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Find us on social</h4>
                <ul class="social-links">
                    
                    <li><a href="#"><i class="fa-brands fa-instagram"></i> Instagram</a></li>
                    <li><a href="#"><i class="fa-brands fa-tiktok"></i> TikTok</a></li>
                    <li><a href="#"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 TrimTime Barber & Studio. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>

