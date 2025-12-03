<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EZY Skills</title>
    <link rel="icon" href="img/headerAndFooter/header1.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/cousers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/log.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @yield('css')
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ Auth::user()->id }}">
    @endauth
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar">
        <div class="logo-container">

            <div class="logo-text">
                <div class="logo-main">
            <img class="headerlogo" src="img/headerAndFooter/header1.png" alt="logo">
                </div>
            </div>
        </div>

        <ul class="nav-menu">
            <li><a href="{{ route('home') }}" class="{{ request()->is('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('coursesselector') }}" class="{{ request()->is('coursesselector') ? 'active' : '' }}">Course Selector</a></li>
            <li><a href="{{ route('courses') }}" class="{{ request()->is('courses') ? 'active' : '' }}">Courses</a></li>
            <li><a href="{{ route('price') }}" class="{{ request()->is('price') ? 'active' : '' }}">Pricing</a></li>
            <li><a href="{{ route('faq') }}" class="{{ request()->is('faq') ? 'active' : '' }}">FAQ</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact US</a></li>
        </ul>
    @guest
        <div class="auth-buttons">
            <a href="{{ route('login') }}" class="btn btn-login">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-create">Create Account</a>
        </div>
    @endguest
    @auth
        <div class="auth-buttons">

            <div class="dropdown" x-data="{ open: false }">
                <img src="{{ asset('img/log/Settings.svg') }}" alt="Settings" @click="open = !open" class="settings-icon cursor-pointer">
                <div x-show="open" @click.away="open = false" x-transition class="dropdown-menu">
                    <div class="profile-container">
                        <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('img/log/avatar.png') }}" alt="Profile" class="profile-image">
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">Profile</a>
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a>
                </div>
            </div>
            <div class="profile-nav">
                <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('img/log/avatar.png') }}" alt="Profile" class="profile-nav-image">
            </div>
        </div>
        
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth
    </nav>

    <div>
        @yield('content')
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="logo-container">

                        <div class="logo-text">
                            <div class="logo-main">
                                <img src="img/headerAndFooter/footer1.png" alt="logo">
                            </div>
                        
                        </div>
                    </div>
                    <p class="footer-description">
                        Let us build your career together be the first person to transform yourself with our unique & world class corporate level trainings.
                    </p>
                    <div class="newsletter">
                        <h3>Subscribe Our Newsletter</h3>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your Email address" required>
                            <button type="submit"><i class="fas fa-arrow-right"></i></button>
                        </form>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Quick <span>Links</span></h3>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('home') }}">Our Story</a>
                        <a href="{{ route('courses') }}">Best Courses</a>
                        <a href="{{ route('faq') }}">Your FAQ's</a>
                        <a href="{{ route('home') }}">Cancellation & Refunds</a>
                        <a href="{{ route('contact') }}">Contact US</a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Contact <span>Us</span></h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Navasathan Complex,<br>8th Floor, 406, 606 Ajay<br>Class Tower, SD Road,<br>Secunderbad, Telangana</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@ezyskills.in</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <div>+91 8142648903</div>
                                <div>+91 9474848669</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-legal">
                    <a href="#">Terms & Conditions</a>
                    <a href="#">Privacy Policy</a>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>
    @yield('script')
</body>
</html>