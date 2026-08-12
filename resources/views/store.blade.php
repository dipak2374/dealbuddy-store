@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>store</title>
    <style>

        .all-store{
            margin-bottom: 40px;
        }

        .store-container{
            max-width: 1320px;
            margin: 0 auto;
        }

        .store-container h1{
            font-size: 30px;
            font-weight: 600;
            line-height: 38px;
        }

        .store-content{
            display: flex;
            gap: 20px;
        }

        .filter{
            width: 100%;
            max-width: 1000px;
            position: relative;
        }

        .filter input{
            display: block;
            width: 100%;
            padding: 11px 36px 11px 16px;
            border: none;
            font-size: 16px;
            color: black;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 10px;
        }

        .filter span{
            position: absolute;
            right: 48px;
            top: 50%;
            transform: translateY(-50%);?
            border: none;
        }

        .filter i{
            font-size: 18px;
            background: none;
        }

        .dropdown-btn{
            display: flex;
            gap: 20px;
        }

        .dropdown-one{
            width: fit-content;
            font-size: 16px;
            border: 1px solid rgba(0,0,0,.15);
            box-shadow: 0 1px 2px #1018280d;
            border-radius: 10px;
            padding: 15px;
        }

        .dropdown-two{
            border: 1px solid rgba(0,0,0,.15);
            box-shadow: 0 1px 2px #1018280d;
            width: fit-content;
            font-size: 16px;
            border-radius: 10px;
            padding: 15px;
        }

        .store-list {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #adadad;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 313px;
        }

        .background {
            height: 110px;
            background: url('{{ asset('images/background.jpg') }}') center / cover no-repeat;
        }

        .store-image {
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .store-image img {
            width: 96px;
            height: 97px;
            margin-top: -60px;
            border-radius: 10px;
            object-fit: contain;
            background: #fff;
            padding: 4px;
        }

        .store-image p {
            margin: 0;
            font-weight: 600;
            font-size: 15px;
        }

        .store-text {
            margin-top: -25px;
            margin-left: 20px;
            font-weight: 700;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="store-container">
        <h1>All Stores</h1>
        <h2>Find your store and grab a deal!</h2>
        <div class="store-content">
            <div class="filter">
                <input type="text" placeholder="search here">
                <span><i class="fa fa-search search-icon"></i></span>
            </div>
            <div class="dropdown-btn">
                <select class="dropdown-one">
                    <option value="">Discount Type</option>
                    <option value="">All Discount Type</option>
                    <option value="">% off</option>
                    <option value="">$ off</option>
                    <option value="">Buy X and get Y Free</option>
                    <option value="">Cashback</option>
                    <option value="">Reward Points</option>
                    <option value="">Free Shipping</option>
                    <option value="">Competition</option>
                </select>
                <select class="dropdown-two">
                    <option value="">Categories</option>
                    <option value="">All Categories</option>
                    <option value="">Travel</option>
                    <option value="">Broadband</option>
                    <option value="">Sport & Fitness</option>
                    <option value="">Food</option>
                    <option value="">Fashion</option>
                    <option value="">Home & Living</option>
                    <option value="">Health & Beauty</option>
                    <option value="">Automotive</option>
                    <option value="">Technology & Electrical</option>
                    <option value="">Activities</option>
                    <option value="">Stationary</option>
                </select>
            </div>
        </div>
        <div class="all-store">
            <h2>Online Stores</h2>
            <div class="store-wrapper">
                @foreach($online_store as $store)
                    <div class="store-list">
                    <div class="background"></div>
                    <div class="store-image">
                        <img src="{{ asset($store->image) }}" alt="">
                    </div>
                    <div class="store-text">
                        <h3>{{ $store->name }}</h3>
                    </div>
                </div>
                @endforeach
            </div>

            <h2>Physical Stores</h2>
            <div class="store-wrapper">
                @foreach($physical_store as $store)
                    <div class="store-list">
                    <div class="background"></div>
                    <div class="store-image">
                        <img src="{{ asset($store->image) }}" alt="">
                    </div>
                    <div class="store-text">
                        <h3>{{ $store->name }}</h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>

@include('layout.footer')