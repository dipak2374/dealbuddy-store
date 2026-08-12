@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deals Page</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .index-container {
            max-width: 1320px;
            margin: 40px auto;
        }

        .main-title {
            font-size: 32px;
            margin-bottom: 30px;
        }

        .content {
            display: flex;
            gap: 25px;
        }

        .category-box {
            width: 320px;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #ddd;
        }

        .category-box h3 {
            margin-bottom: 15px;
        }

        .category-box ul {
            list-style: none;
        }

        .category-box ul li a{
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            color: #000;
            padding: 14px 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }

        .icons {
            background: #00c86d;
            color: white;
            padding: 8px;
            border-radius: 8px;
            margin-right: 10px;
        }

        .arrow {
            color: #000;
            font-size: 30px;
        }

        .view-all {
            text-align: center;
            color: #22c55e;
            margin-top: 15px;
            cursor: pointer;
            font-weight: bold;
        }

        .banner {
            flex: 1;
            background: #ddd;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner img{
            width: 800px;
            height: auto;
        }

        .offer-deal{
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            height: 20%;
            margin: 30px auto;
            cursor: pointer;
        }

        .offer-deal a{
            text-decoration: none;
        }

        .offer-content{
            background: url('{{ asset('images/home-deals.png') }}');
            width: 95%;
        }

        .offers{
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: center;
            background: rgba(0, 0, 0, .5);
            padding: 50px 0;
            height: 200px;
            border-radius: 10px;
            color: white;
        }

        .offers h2{
            font-size: 36px;
            line-height: 44px;
        }

        .offers p{
            margin: 0;
            line-height: 24px;
        }

        .deal-content{  
            background: url('{{ asset('images/home-coupons.png') }}');
            width: 95%;
        }

        .deals {
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: center;
            background: rgba(0, 0, 0, .5);
            padding: 50px 0;
            height: 200px;
            border-radius: 10px;
            color: white;
        }

        .deals h2{
            font-size: 36px;
            line-height: 44px;
        }

        .deals p{
            margin: 0;
            line-height: 24px;
        }
        .subscribe{
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
            padding-left: 2rem;
            padding-right: 2rem;
            max-width: 1320px;
            margin: 40px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #e3faed;
            border-radius: 10px;
        }

        .subscribe h2{
            font-size: 24px;
            line-height: 1.4;
            font-weight: 600;
            margin: auto 0;
        }

        .subscribe-form{
            display: flex;
            border-radius: 10px;
            background-color: white;
            padding: 0px 10px 0px 20px;
            width: 500px;
        }

        .form-in{
            display: flex;
        }

        .input-icon{
            width: 360px;
        }

        .input-icon label{
            margin-bottom: 0;
            line-height: 1;
            font-size: 22px;
            color: #a8a8a8;
            transform: translateY(-50%);
        }

        .subscribe input{
            border: none;
            border-style: none;
            color: black;
            box-shadow: unset ;
            background-color: transparent ;
            height: 50px; 
            width: 280px;  
            line-height: 50px;
            font-size: var(--fontSize);
            font-weight: 400;
            padding: 0 15px 0 5px;
        }

        .subscribe input:focus{
            outline: none;
        }

        .subscribe-btn{
            max-width: 20px;
        }

        .subscribe-btn button{
            margin: 4px 0 4px 0;
            padding: 12px 23px;
            border-radius: 10px;
            border: none;
            transition: .5s;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: white;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
        }

        .subscribe-btn button:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: black;
        }

        .more {
            text-align: center;
            margin-top: 5rem;
            margin-bottom: 5rem;
            font-weight: 400;
            font-size: 18px;
            line-height: 24px;
        }

        .more a{
            color: #00c86d;
            text-decoration: none;
        }

        .popular{
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-left: unset;
            background: #e3faed;
            border-radius: 10px;
            padding: 20px 20px;
        }

        .popular h2{
            font-size: 26px;
        }

        .popular a{
            border-radius: 5px;
            border: none;
            padding: 10px 24px;
            display: inline-block;
            transition: .5s;
            box-shadow: unset;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: white;
            line-height: 1.4;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
        }

        .popular a:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: black;
        }

        .card-container{
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-top: 50px;
            margin-bottom: 100px;
        }

        .deal-card{
            width: 300px;
            height: 420px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .card-image{
            height: 200px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category{
            top: 20px;
            left: 20px;
            position: absolute;
            background: rgba(0,0,0,.75);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 15px;
        }

        .wishlist{
            position: absolute;
            top: 15px;
            right: 15px;
            color: #f5c400;
            font-size: 20px;
            cursor: pointer;
        }

        .tag-icon img{
            border-radius: 6px 6px 0 0;
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        .card-content{
            background: white;
            padding: 20px;
            display: flex;
            flex-grow: 1;
            flex-direction: column;
            justify-content: space-between;
        }

        .sale{
            font-size: 12px;
            color: #777;
            margin-bottom: 6px;
            display: block;
        }

        .card-content h3{
            font-size: 16px;
            margin-bottom: 14px;
        }

        .info{
            margin: 0;
            font-size: 14px;
            line-height: 20px;
        }

        .info i{
            margin-right: 6px;
        }

        .deal-btn{
            width: 100%;
            margin-top: 15px;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .deal-btn:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: black;
        }

        .coupon-container{
            display: flex;
            gap: 30px;
            margin-top: 40px;
        }
        
        .coupon-card{
            max-width: 330px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        /* top section */
        .card-top{
            height: 152px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #cfcfcf;
            border-radius: 10px 10px 0 0;
            border-bottom: none;
        }

        .card-top img{
            border-radius: 6px 6px 0 0;
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        
        .tag{
            top: 20px;
            left: 20px;
            position: absolute;
            background: rgba(0, 0, 0, .75);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 15px;
        }
        
        .heart{
            position:absolute;
            top:15px;
            right:15px;
            color:#f2c200;
            font-size:20px;
        }
        
        /* middle cut circle */
        
        .coupon-card:before,
        .coupon-card:after{
            content:"";
            position:absolute;
            width:25px;
            height:25px;
            background:#fff;
            border-radius:50%;
            top: 63%;
        }
        
        .coupon-card:before{
            left:-12px;
        }
        
        .coupon-card:after{
            right:-12px;
        }
        
        /* content */
        
        .card-body{
            padding:20px;
            border: 1px dashed #cfcfcf;
            background: rgba(67, 223, 154, .05);
            border-top: none;
            border-bottom-right-radius: 15px;
            border-bottom-left-radius: 15px;
        }
        
        .type{
            color:#7a7a7a;
            font-size:12px;
            margin-bottom:8px;
        }
        
        .title{
            font-weight: 300;
            font-size:18px;
            margin-top:15px;
            margin-bottom: 9px;
            height: 65px;
        }

        .card-info{
            padding:20px;
            background: #e3faed;
            border: 1px dashed #cfcfcf;
            border-top: none;
            border-radius: 15px;
        }
        
        .info{
            display:flex;
            align-items:center;
            gap:8px;
            font-size:14px;
            margin-bottom:8px;
        }
        
        .show-btn{
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            border: none;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .show-btn:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000;
        }

        .learn{
            border: 1px dashed rgba(0, 0, 0, .15);
            box-sizing: border-box;
            text-align: center;
            border-radius: 10px;
            padding: 12px 0;
            margin: 0 0 30px;
            font-size: 14px;
            color: #00000080;
        }

        .learn a{
            color: #43df9ae6;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="index-container">
        <h1 class="main-title">Find the best deals and coupons near you</h1>
        <div class="content">
            <div class="category-box">
                <h3>Top Categories</h3>
                <ul>
                    <li><a href="{{ route('travel') }}"><img class="icons" src="{{ asset('images/travel.png') }}" alt="">Travel<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('broadband') }}"><img class="icons" src="{{ asset('images/broadband.png') }}" alt="">Broadband<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('sports&fitness') }}"><img class="icons" src="{{ asset('images/sports.png') }}" alt="">Sport & Fitness<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('food') }}"><img class="icons" src="{{ asset('images/food.png') }}" alt="">Food<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('fashion') }}"><img class="icons" src="{{ asset('images/fashion.png') }}" alt="">Fashion<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('home&living') }}"><img class="icons" src="{{ asset('images/home.png') }}" alt="">Home & Living<span class="arrow">›</span></a></li>
                    <li><a href="{{ route('health&beauty') }}"><img class="icons" src="{{ asset('images/health.png') }}" alt="">Health & Beauty<span class="arrow">›</span></a></li>
                </ul>
                <div class="view-all"><a href="{{ route('categories') }}" style="color: #22c55e; text-decoration: none;">View all categories</a></div>
            </div>
            <div class="banner">
                <div class="slider" style="position: relative; width: 100%; height: 100%; overflow: hidden;">
                    <img class="slide" src="{{ asset('images/how-it-works.jpg') }}" style="width:100%; display:block; position:absolute; left:0; top:0; opacity:1; transition: opacity 0.5s;" alt="Slide 1">
                    <img class="slide" src="{{ asset('images/slider.png') }}" style="width:100%; display:block; position:absolute; left:0; top:0; opacity:0; transition: opacity 0.5s;" alt="Slide 2">
                    <img class="slide" src="{{ asset('images/travel.jpg') }}" style="width:100%; display:block; position:absolute; left:0; top:0; opacity:0; transition: opacity 0.5s;" alt="Slide 3">
                    <button class="prev" style="position:absolute;top:50%;left:10px;transform:translateY(-50%);background:#fff;border:none;padding:8px 12px;cursor:pointer;border-radius:50%;">&#10094;</button>
                    <button class="next" style="position:absolute;top:50%;right:10px;transform:translateY(-50%);background:#fff;border:none;padding:8px 12px;cursor:pointer;border-radius:50%;">&#10095;</button>
                </div>
            </div>
        </div>
        <div class="offer-deal">
            <div class="offer-content">
                <a href="https://coupons.dealbuddy.co.nz/" target="_blank">
                    <div class="offers">
                        <h2>Offers</h2>
                        <p>Pulled by our</p>
                        <p>smart bots</p>
                    </div>
                </a>
            </div>
            <div class="deal-content">
                <a href="{{ route('deals') }}">
                    <div class="deals">
                        <h2>Deals</h2>
                        <p>Added by</p>
                        <p>vendors and our team</p>
                    </div>
                </a>
            </div>
        </div>
        <div class="subscribe">
            <h2>Join the deals wagon and start saving..</h2>
            <form action="" class="subscribe-form">
                <div class="form-in">
                    <div>
                        <div class="input-icon">
                            <label for="image"><i class="fa fa-envelope"></i></label>
                            <input type="email" placeholder="Enter your email address">
                        </div>
                    </div>
                    <div class="subscribe-btn">
                        <button>Subscribe</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="popular">
            <h2>Popular Sales</h2>
            <a href="">View all</a>
        </div>
        <div class="card-container">
            @foreach($deals as $deal)
            <div class="deal-card">
                <div class="card-image">
                    <span class="category">{{ $deal->category ?? 'N/A' }}</span>
                    <i class="fa-regular fa-heart wishlist"></i>
                    <div class="tag-icon">
                        <img src="{{ asset('storage/'.$deal->image) }}" width="100">
                    </div>   
                </div>
                <div class="card-content">
                    <p class="sale">{{ $deal->type ?? 'SALE - ONLINE / IN STORE' }}</p>
                    <h4 style="height: 65px;">{{ $deal->description }}</h4>
                    <p class="info"><i class="fa-solid fa-location-dot"></i> {{ $deal->location ?? 'NZ Wide' }}</p>
                    <p class="info"><i class="fa-regular fa-calendar"></i> Expires In {{ $deal->expires_in ?? 'N/A' }} days</p>
                    <button class="deal-btn">View Deal</button>
                </div>
            </div>
            @endforeach
        </div>
        <div class="popular">
            <h2>Popular Coupons</h2>    
            <a href="">View all</a>
        </div>
        <div class="coupon-container">
            @foreach($coupons as $coupon)
            <div class="coupon-card">
                <div class="card-top">
                    <span class="tag">{{ $coupon->category }}</span>
                    <i class="fa-regular fa-heart heart"></i>
                    <img src="{{ asset('storage/'.$coupon->image) }}" width="100">
                </div>
                <div class="card-body">
                    <span class="type">{{ $coupon->type }}</span>
                    <h4 class="title">{{ $coupon->description }}</h4>
                </div>
                <div class="card-info">
                    <div class="info">
                        <i class="fa-solid fa-location-dot"></i> {{ $coupon->location }}
                    </div>
                    <div class="info">
                        <i class="fa-regular fa-calendar"></i> 
                        Expires In {{ $coupon->expiry_date }} days
                    </div>
                    <button class="show-btn" data-code="{{ $coupon->code }}">
                        Show Code
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div class="subscribe">
            <h2>Join the deals wagon and start saving..</h2>
            <form action="" class="subscribe-form">
                <div class="form-in">
                    <div>
                        <div class="input-icon">
                            <label for="image"><i class="fa fa-envelope"></i></label>
                            <input type="email" placeholder="Enter your email address">
                        </div>
                    </div>
                    <div class="subscribe-btn">
                        <button>Subscribe</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="learn">
            <p>When you buy through links on dealbuddy, we may earn a commission. <a href="{{ route('terms') }}">Learn More</a></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentSlide = 0;
            const slides = document.querySelectorAll('.banner .slide');
            const total = slides.length;
            function showSlide(idx) {
                slides.forEach((slide, i) => {
                    slide.style.opacity = (i === idx) ? '1' : '0';
                });
            }
            document.querySelector('.banner .prev').onclick = function() {
                currentSlide = (currentSlide - 1 + total) % total;
                showSlide(currentSlide);
            };
            document.querySelector('.banner .next').onclick = function() {
                currentSlide = (currentSlide + 1) % total;
                showSlide(currentSlide);
            };
            // Optional: auto-slide
            setInterval(function() {
                currentSlide = (currentSlide + 1) % total;
                showSlide(currentSlide);
            }, 5000);
        });
    </script>
</body>
</html>
@include('layout.footer')