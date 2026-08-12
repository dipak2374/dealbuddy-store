@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DealBuddy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        .hero{
            background: linear-gradient(rgba(0, 0, 0, 0.68), rgba(0, 0, 0, 0.68)),
            url('{{ asset('images/how-it-works.jpg') }}') no-repeat center center/cover;
            color:white;
            padding:140px 20px;
        }

        .hero h2{
            max-width: 1320px;
            margin: auto;
            text-align:center;
            font-size:30px;
            margin-bottom:20px;
        }

        .hero p{
            max-width: 1320px;
            margin:0 auto;
            font-size:18px;
            margin-top: 12px;
            opacity: .95;
            line-height:1.6;
        }

        .section{
            padding:60px 20px;
        }

        .section h3{
            text-align:center;
            font-size: 30px;
            line-height: 38px;
            margin-bottom: 50px;
        }

        .card-container{
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .card{
            display: flex;
            align-items: center;
            height: 100%;
            background: var(--whiteColor);
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
            padding: 14px;
            width: 640px;
        }

        .icon-box{
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 60px;
            width: 60px;
            border-radius: 6px;
            background: #00c86d;
            color: white;
            margin-right: 20px;
        }

        .content h4{
            font-weight: 600;
            font-size: 17px;
            line-height: 1.4;
        }

        .content p{
            font-weight: 400;
            font-size: 14px;
            line-height: 1.4;
            margin: 0;
        }

        .how-find{
            background: #f5fdfa;
            padding: 60px 20px;
            text-align: center;
        }

        .how-find h3{
            text-align:center;
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
            margin-bottom: 50px;
        }

        .mini-card{
            background:white;
            width:420px;
            padding:25px;
            border-radius:8px;
            border:1px solid rgba(0,0,0,.15);
        }

        .mini-card i{
            background: #00c86d;
            color:white;
            font-size: 24px;
            padding: 15px;
            border-radius:8px;
            margin-bottom:15px;
            height: 60px;
            width: 60px;
        }

        .mini-card h5{
            font-weight: 600;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 10px;
        }

        .mini-card p{
            font-weight: 400;
            font-size: 14px;
            line-height: 1.4;
            margin: 0;
        }

        .business{
            padding:60px 20px;
            text-align:center;
        }

        .business h3{
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
            margin-bottom: 20px;
        }

        .business p{
            font-size:18px;
            color:#555;
        }

        .black-box{
            background:black;
            color:white;
            max-width:1320px;
            margin:30px auto; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
            padding: 18px 24px;
        }

        .btn{
            border-radius: 5px;
            border: none;
            padding: 10px 24px;
            display: inline-block;
            font-size: 20px;
            box-shadow: unset;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: white;
            line-height: 1.4;
            font-weight: 500;;
        }

        .btn:hover{
            color: black;
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        }

        .subscribe{
            background:#e3faed;
            padding:30px;
            max-width:1320px;
            margin:40px auto;
            border-radius:8px;
            font-size:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:10px;
        }

        .subscribe input{
            padding: 10px;
            font-size: 18px;
            width: 350px;
            height: 50px;
            border: 1px solid #ccc;
            border-radius:5px;
        }

        .subscribe input::placeholder{
            font-size: 18px;
        }

        .more{
            text-align:center;
            padding:20px;
            font-size:17px;
        }

        .more a{
            color:#1cc88a;
            text-decoration:none;
        }

    </style>
</head>
<body>

    <section class="hero">
        <h2>Are you a customer ?</h2>
        <p>
            DealBuddy brings together the best savings and discounts, offering great value for shopping – online or in-store. The biggest problem we are trying to solve is providing real, working deals and coupons to you. We save the time and energy you spend hunting for deals over the internet. On DealBuddy, all deals and coupons are uploaded by actual retailers or our admin team and updated on a regular basis, which guarantees both the genuineness and functionality of coupons.
        </p>
    </section>

    <section class="section">
        <h3>Types of offers you can find on dealbuddy</h3>

        <div class="card-container">
            <div class="card">
                <div class="icon-box">
                    <i style="font-size:24px;" class="fa fa-tag"></i>
                </div>
                <div class="content">
                    <h4>Sales</h4>
                    <p>Every store runs promotional sales making it more affordable for customers to purchase costlier items. Now you have a single place to find sales promotions offered by a wide range of stores. We make sure that only genuine sales promotions are listed on dealbuddy..</p>
                </div>
            </div>

            <div class="card">
                <div class="icon-box">
                    <i style="font-size:24px;" class="fa fa-ticket"></i>
                </div>
                <div class="content">
                    <h4>Coupons</h4>
                    <p>These are the codes that you can use to access discounts when purchasing an item. We save you time by providing genuine and functioning coupons that are uploaded by real vendors across New Zealand. Either use them online or in-store and save more.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="how-find">
        <h3>How to find offers</h3>

        <div class="card-container">
            <div class="mini-card">
                <i class="fa fa-th-large"></i>
                <h5>Find by categories</h5>
                <p>We have a wide range of categories for you to easily filter and find the exact deals you are looking for.</p>
            </div>

            <div class="mini-card">
                <i class="fa fa-map-marker-alt"></i>
                <h5>Search on the map</h5>
                <p>Use our Map feature to locate stores offering deals near you and filter down the search to find an offer.</p>
            </div>

            <div class="mini-card">
                <i class="fa fa-store"></i>
                <h5>Find by stores</h5>
                <p>Easily search for your faviourite brands and find out the deals and discounts they are offering.</p>
            </div>
        </div>
    </section>

    <section class="business">
        <h3>Are you a business owner?</h3>
        <p>
           We’re dedicated to delivering innovative promotional media solutions including coupons, codes and cashback offers to help you achieve your goals and help customers <br> save more of their hard-earned money.
        </p><br><br><br><br>

        <a href="{{ route('business') }}" style="text-decoration:none; color:#12c722;">Know more</a>

        <div class="black-box">
            <span style="font-size:20px;">List your business on dealbuddy</span>
            <button class="btn">Get Started</button>
        </div>

        <div class="more">
            More Questions ? <a href="#">Contact Us</a>
        </div>
    </section>

    <div class="subscribe">
        <span style="font-size: 25px;">Join the deals wagon and start saving..</span>
        <div>
            <input type="email" placeholder="Enter your email address">
            <button class="btn">Subscribe</button>
        </div>
    </div>

</body>
</html>

@include('layout.footer')