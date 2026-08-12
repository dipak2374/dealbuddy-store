@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .category-container{
            max-width: 1320px;
            margin: 0 auto;
        }

        h1{
            font-weight: 600;
            font-size: 30px;
            line-height: 38px;
            margin-top: 5%;
            margin-bottom: 5%;
        }

        .all-category{
            display: flex;
            flex-direction: row;
            gap: 22px;
        }

        .category-contant{
            border: 1px solid rgba(0, 0, 0, .15);
            box-sizing: border-box;
            border-radius: 10px;
            padding: 20px;
            margin: 1px;
            width: 200px;
            height: auto;
        }

        .category-contant a:hover{
            color: #309868;
        }

        .category-contant img{
            background: #00c86d;
            margin: 0 auto 16px;
            padding: 15px;
            width: 30px;
            height: 30px;
            box-shadow: 0 1px 2px #1018280d;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-contant h3{
            font-size: 16px;
            line-height: 24px;
            font-weight: normal;
            text-align: center;
            margin: 0;
        }

        a{
            text-decoration: none;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="category-container">
        <h1>Categories</h1>
        <div class="all-category">
            <div class="category-contant">
                <a href="{{ route('travel') }}">
                    <img src="{{ asset('images/travel.png') }}" alt="">
                    <h3>Travel</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('broadband') }}">
                    <img src="{{ asset('images/broadband.png') }}" alt="">
                    <h3>Broadband</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('sports&fitness') }}">
                    <img src="{{ asset('images/sports.png') }}" alt="">
                    <h3>Sports & Fitness</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('food') }}">
                    <img src="{{ asset('images/food.png') }}" alt="">
                    <h3>Food</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('fashion') }}">
                    <img src="{{ asset('images/fashion.png') }}" alt="">
                    <h3>Fashion</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('home&living') }}">
                    <img src="{{ asset('images/home.png') }}" alt="">
                    <h3>Home & Living</h3>
                </a>
            </div>
        </div><br>

        <div class="all-category">
            <div class="category-contant">
                <a href="{{ route('health&beauty') }}">
                    <img src="{{ asset('images/health.png') }}" alt="">
                    <h3>Health & Beauty</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('automotive') }}">
                    <img src="{{ asset('images/automative.png') }}" alt="">
                    <h3>Automotive</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('technology&electrical') }}">
                    <img src="{{ asset('images/tech.png') }}" alt="">
                    <h3>Technology & Electrical</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('activities') }}">
                    <img src="{{ asset('images/activities.png') }}" alt="">
                    <h3>Activities</h3>
                </a>
            </div>
            <div class="category-contant">
                <a href="{{ route('stationary') }}">
                    <img src="{{ asset('images/stationary.png') }}" alt="">
                    <h3>Stationary</h3>
                </a>
            </div>
        </div><br><br><br>
    </div>
</body>
</html>

@include('layout.footer')