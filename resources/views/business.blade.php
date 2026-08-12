@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Your Business - DealBuddy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        .hero{
            height:400px;
            background: linear-gradient(rgba(0,0,0,0.68), rgba(0,0,0,0.68)),url('{{ asset('images/list-your-business.jpg') }}') center/cover no-repeat;
            color:white;
            padding: 140px 20px;
        }

        .hero-content{
            max-width: 1320px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: start;
            line-height: 2;
        }

        .hero h2{
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
        }

        .hero p{
            margin-bottom: 20px;
            font-size:19px;
            margin-top: 12px;
            opacity: .95;
        }

        .btn{
            padding:8px 18px;
            border-radius:5px;
            border:none;
            cursor:pointer;
            margin:5px;
        }

        .btn-green{
            border-radius: 5px;
            border: none;
            padding: 10px 24px;
            display: inline-block;
            transition: var(--transition);
            box-shadow: unset;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: var(--whiteColor);
            line-height: 1.4;
            font-weight: 500;
            font-size: 14px;
        }

        .btn-green:hover{
            color: #000;
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        }

        .btn-green a{
            text-decoration: none;
            color: #fff;
        }

        .btn-green a:hover{
            color: #000;
        }

        .btn-outline{
            border-radius: 5px;
            border: none;
            padding: 10px 24px;
            display: inline-block;
            transition: var(--transition);
            box-shadow: unset;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: #000;
            line-height: 1.4;
            font-weight: 500;
            font-size: 14px;
        }

        .btn-outline:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);            
        }

        .section{
            padding:60px 20px;
            text-align:center;
        }

        .section h3{
            font-size: 30px;
            line-height: 38px;
            margin-bottom: 0;
        }

        .section p{
            margin-top: 12px;
            font-size: 16px;
            margin-bottom: 4rem;
            line-height: 1.8;
        }

        .feature-box{
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .feature{
            display: flex;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
            padding: 14px;
            width: 424px;
            height: 100px;
        }

        .feature i{
            background: #12c766;
            color:white;
            padding:15px;
            border-radius:6px;
            margin-right:15px;
            font-size: 30px;
            width: 60px;
            height: auto;
        }

        .feature span{
            font-size: 18px;
            font-weight: 500;
        }

        .works{
            background:#e9f5ef;
            padding:60px 20px;
            text-align:center;
        }

        .works h1{
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
            margin-bottom: 18px;
        }

        .works-p{
            font-size: 16px;
            margin-bottom: 3rem;
            line-height: 1.8;
        }

        .step-container{
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .step{
            display: flex;
            width: 424px;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background: white;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
            padding: 26px 20px;
        }

        .step img{
            background:#d4f3e2;
            color:#1cc88a;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .step h4{
            color: #00c86d;
            font-weight: 500;
            font-size: 20px;
            line-height: 30px;
            padding: 10px 0;
        }

        .step h3{
            font-weight: 500;
            font-size: 18px;
            line-height: 24px;
        }

        .step p{
            font-size: 14px;
            line-height: 20px;
            margin: 0;
        }

        .cost-content{
            max-width: 1320px;
            margin: 0 auto;
            text-align: center;
        }

        .cost{
            padding-top: 40px;
            padding-bottom: 100px;
        }

        .cost h1{
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
            margin-bottom: 10px;
        }

        .cost p{
            color: #818181;
        }

        .black-box{
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
            padding: 25px 24px;
            background: black;
            color: white;
        }

        .black-box h2{
            font-size: 20px;
            margin-bottom: 0;
        }

        .black-box button{
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            border-radius: 5px;
            border: none;
            padding: 10px 24px;
            display: inline-block;
            transition: var(--transition);
            box-shadow: unset;
            color: white;
            font-size: 20px;
            line-height: 1.4;
            font-weight: 500;
        }

        .black-box button:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000;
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
    </style>
</head>
<body>
    <section class="hero">
        <div class="hero-content">
            <h2>Add your business on dealbuddy</h2>
            <p>Promote your deals and attract more customers.</p>
            <div class="btn-container">
                <button class="btn btn-green"><a href="{{ route('register') }}">Sign up</a></button>
                <button class="btn btn-outline"><a href="{{ route('login') }}" style="text-decoration: none; color: #000;">Already Registered? Login</a></button>
            </div>
        </div>
    </section>

    <section class="section">
        <h3>Why should you add your businesses on dealbuddy?</h3>
        <p>A cost-effective platform connecting local businesses with local customers.</p>

        <div class="feature-box">
            <div class="feature">
                <i class="fa fa-dollar"></i>
                <span>Totally Free</span>
            </div>

            <div class="feature">
                <i class="fa fa-thumbs-up"></i>
                <span>Easy sign up, no contract</span>
            </div>

            <div class="feature">
                <i class="fa fa-map-marker-alt"></i>
                <span>Geo-targeted, hyperlocal</span>
            </div>
        </div>
    </section>

    <section class="works">
        <h1>How it works ?</h1>
        <p class="works-p">Dealbuddy is a one stop shop for local deals and coupons</p>

        <div class="step-container">
            <div class="step">
                <img src="{{ asset('images/business.png') }}" alt="">
                <h4>Step 1</h4>
                <h3>Sign up and add your business</h3>
                <p>Sign up as a user then navigate to 'Add your business' and fill in some basic details about your registered NZ business.</p>
            </div>

            <div class="step">
                <img src="{{ asset('images/store-img.png') }}" alt="">
                <h4>Step 2</h4>
                <h3>Create your store (s)</h3>
                <p>Setup your online or physical store profile, enter website or address details and upload a logo.</p>
            </div>

            <div class="step">
                <img src="{{ asset('images/deals.png') }}" alt="">
                <h4>Step 3</h4>
                <h3>Upload your deal (s)</h3>
                <p>Add your special deal by adding details of the deal, enter a start and an end date and upload image(s) of the deal.</p>
            </div>
        </div>
    </section>

    <section class="cost-content">
        <div class="cost">
            <h1>How much does it cost ?</h1>
            <p>Nothing! Yes, it costs nothing to list your store and deals on Dealbuddy.</p>
        </div>

        <div class="black-box">
            <h2>List your business on dealbuddy</h2>
            <button>Get Started</button>
        </div>

        <div class="more">
            More Questions ? <a href="#">Contact Us</a>
        </div>
    </section>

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
</body>
</html>

@include('layout.footer')