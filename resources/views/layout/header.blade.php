@include('layout.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>DealBuddy</title>
</head>
<body>
    <header class="main-header">
        <div class="header-top">
            <div class="container">
                <div class="logo">
                    <a href="{{ route('index') }}"><img src="{{ asset('images/Logo.png') }}" alt="DealBuddy"></a>
                </div>

                <!-- Location -->
                <div class="location">
                    <span class="icon"><img src="{{ asset('images/locat.png') }}" alt=""></span>
                    <select>
                        <option>NZ wide</option>
                        <option>Cambridge</option>
                        <option>Hamilton</option>
                        <option>Rotorus</option>
                    </select>
                </div>

                <div class="search-container">
                    <input type="text" placeholder="Find your perfect deal" name="search">
                    <i class="fa fa-search search-icon"></i>
                </div>

                <div class="kia">
                    @if(Auth::check())
                        <a href="{{ route('profile') }}" style="text-decoration: none;"><button class="login-button"><img src="{{ asset('images/user.png') }}" alt=""> Profile</button></a>
                    @else
                        <a href="{{ route('login') }}" style="text-decoration: none;"><button class="login-button"><img src="{{ asset('images/user.png') }}" alt=""> Login</button></a>
                    @endif
                </div>
            </div>
        </div>

        <div class="header-bottom">
            <div class="nav-container">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <nav class="nav-menu" id="navMenu">
                    <a href="{{ route('categories') }}"><img src="{{ asset('images/menu.png') }}" alt=""> Categories</a>
                    <div class="dropdown">
                        <a class="dropbtn"><i class="fas fa-store"></i> Stores</a>
                        <div class="dropdown-content">
                            <a href="{{ route('store') }}">All Stores</a>
                            <a href="{{ route('store-online') }}">Online Stores</a>
                            <a href="{{ route('store-physical') }}">Physical Stores</a>
                            <a href="{{ route('referral') }}">Referral Code</a>
                        </div>
                    </div>
                    <a href="{{ route('deals') }}"><i class="fa-solid fa-tags" style="font-size: 18px; padding-right: 7px;"></i> Deals</a>
                    <a href="{{ route('map') }}"><i class="fa-solid fa-location-dot" style="font-size: 20px; padding-right: 7px;"></i> Map</a>
                </nav>
                <div class="profile">
                    <button class="work"><a href="{{ route('how-it-work') }}" style="text-decoration: none; color: inherit;"><i class="far fa-question-circle"></i> How it works</a></button>
                    <button class="list-business"><a href="{{ route('business') }}" style="text-decoration: none; color: inherit;"><i class="fas fa-briefcase"></i> List your business</a></button> 
                </div>
            </div>
        </div>
    </header>
    
    <script>
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const navMenu = document.getElementById('navMenu');
        
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
        
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
            });
        });

        const dropdowns = navMenu.querySelectorAll('.dropdown');
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        });
    </script>
</body>
</html>