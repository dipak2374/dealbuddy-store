<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infinite Manual Slider</title>

    <style>
        body{
            font-family: Arial, sans-serif;
        }

        .slider-container{
            position:relative;
            max-width: 1350px;
            margin:50px auto;
            overflow:hidden;
        }

        .slider{
            display:flex;
            gap:20px;
            overflow:hidden;
            scroll-behavior:smooth;
        }

        /* Card */
        .card{
            min-width:170px;
            height: auto;
            border-radius:12px;
            padding: 25px 17px 0 17px;
            cursor: pointer;
            text-align:center;
            border:1px solid #ddd;
        }

        .card a:hover{
            color: #309868;
        }

        .card img{
            width:40px;
            height:40px;
            background:#1cc96b;
            border-radius:10px;
            margin:0 auto 15px;
            padding: 10px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
        }

        .card a{
            text-decoration: none;
            color: #000;
        }

        /* Arrows */
        .arrow{
            position:absolute;
            top:50%;
            transform:translateY(-50%);
            background:#dff5e8;
            border:none;
            width:45px;
            height:45px;
            border-radius:12px;
            cursor:pointer;
            font-size:20px;
        }

        .left{ 
            left:-10px; 
        }
        .right{
            right:-10px; 
        }

    </style>
</head>
<body>
    <div class="slider-container">
        <button class="arrow left" onclick="slideLeft()">&#10094;</button>
        <div class="slider" id="slider">
            <!-- First Item Clone (for infinite effect) -->
            <div class="card">
                <a href="{{ route('stationary') }}">
                    <img src="{{ asset('images/stationary.png') }}" alt="">
                    <h4>Stationary</h4>
                </a>
            </div>

            <!-- Original Items -->
            <div class="card">
                <a href="{{ route('travel') }}">
                    <img src="{{ asset('images/travel.png') }}" alt="">
                    <h4>Travel</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ ('broadband') }}">
                    <img src="{{ asset('images/broadband.png') }}" alt="">
                    <h4>Broadband</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('sports&fitness') }}">
                    <img src="{{ asset('images/sports.png') }}" alt="">
                    <h4>Sport & Fitness</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('food') }}">
                    <img src="{{ asset('images/food.png') }}" alt="">
                    <h4>Food</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('fashion') }}">
                    <img src="{{ asset('images/fashion.png') }}" alt="">
                    <h4>Fashion</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('home&living') }}">
                    <img src="{{ asset('images/home.png') }}" alt="">
                    <h4>Home & Living</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('health&beauty') }}">
                    <img src="{{ asset('images/health.png') }}" alt="">
                    <h4>Health & Beauty</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('automotive') }}">
                    <img src="{{ asset('images/automative.png') }}" alt="">
                    <h4>Automotive</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('technology&electrical') }}">
                    <img src="{{ asset('images/tech.png') }}" alt="">
                    <h4>Technology & Electrical</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('activities') }}">
                    <img src="{{ asset('images/activities.png') }}" alt="">
                    <h4>Activities</h4>
                </a>
            </div>
            <div class="card">
                <a href="{{ route('stationary') }}">
                    <img src="{{ asset('images/stationary.png') }}" alt="">
                    <h4>Stationary</h4>
                </a>
            </div>

            <!-- Last Item Clone -->
            <div class="card">
                <a href="{{ route('travel') }}">
                    <img src="{{ asset('images/travel.png') }}" alt="">
                    <h4>Travel</h4>
                </a>
            </div>

        </div>

        <button class="arrow right" onclick="slideRight()">&#10095;</button>

    </div>
    <script>
        const slider = document.getElementById("slider");
        const cards = document.querySelectorAll(".card");
        const cardWidth = cards[0].offsetWidth + 20; // width + gap

        // Start from first real item (skip first clone)
        slider.scrollLeft = cardWidth;

        function slideLeft(){
            slider.scrollBy({
                left: -cardWidth,
                behavior: "smooth"
            });
        }

        function slideRight(){
            slider.scrollBy({
                left: cardWidth,
                behavior: "smooth"
            });
        }

        // Infinite loop logic
        slider.addEventListener("scroll", () => {

            // If reached left clone
            if (slider.scrollLeft <= 0) {
                slider.style.scrollBehavior = "auto";
                slider.scrollLeft = slider.scrollWidth - (2 * cardWidth);
                slider.style.scrollBehavior = "smooth";
            }

            // If reached right clone
            if (slider.scrollLeft >= slider.scrollWidth - slider.clientWidth) {
                slider.style.scrollBehavior = "auto";
                slider.scrollLeft = cardWidth;
                slider.style.scrollBehavior = "smooth";
            }
        });
    </script>
</body>
</html>