@include('layout.header')
@include('layout.categories-slider')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deals</title>
    <style>
        .deal-container{
            max-width: 1320px;
            margin: 0 auto;
            margin-bottom: 3%;
        }

        h1{
            font-weight: 600;
            font-size: 26px;
            margin: 0;
            padding-bottom: 6px;
        }
        
        .deal-content{
            display: flex;
            flex-direction: row;
        }

        .sidebar{
            width:260px;
            background:white;
            padding:20px;
            border-radius:10px;
            border:1px solid #ddd;
            height: fit-content;
        }

        .sidebar h3{
            margin-top:0;
        }

        .filter-group{
            margin-bottom:25px;
        }

        .filter-group label{
            display:block;
            margin:8px 0;
            font-size:17px;
        }

        .filter-group input{
            margin-right:8px;
            width: 24px;
            height: 24px;
        }

        input[type="radio"] , input[type="checkbox"]{
            accent-color: green;
        }

        /* Content */
        .content{
            flex:1;
            margin-left:20px;
        }

        /* Tabs */
        .card-container{
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
        }

        .tabs{
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .tab{
            color: #00000080;
            font-weight: 500;
            font-size: 16px;
            line-height: 24px;
            padding: 10px 70px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .tab-active{
            color: #00000080;
            font-weight: 500;
            font-size: 16px;
            line-height: 24px;
            padding: 10px 70px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        /* Cards */
        .deal-card{
            flex-direction: column;
            max-width: 304px;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 8px;
        }

        .card-image{
            height: 200px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image i{
            font-size: 28px;
            color: #fff400;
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

        .tag-icon {
            font-size: 40px;
        }

        .tag-icon img{
            border-radius: 6px 6px 0 0;
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        .card-content{
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sale{
            font-size: 12px;
            color: #777;
            margin-bottom: -5px;
            margin-top: 0px;
            display: block;
        }

        .card-content h4{
            font-weight: 500;
            font-size: 18px;
        }

        .info{
            margin: 0;
            font-size: 16px;
            line-height: 10px;
        }

        .info i{
            margin-right: 6px;
            font-size: 20px;
        }

        .deal-btn{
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
            margin-top: 20px;
            outline: none !important;
        }

        .deal-btn:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: black;
        }

        .coupon-card{
            max-width: 304px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        /* top section */
        .card-top{
            height: 202px;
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
            color: #fff400;
            font-size:28px;
        }

        .coupon {
            
            border: 1px dashed #cfcfcf;
            background: rgba(67, 223, 154, .05);
            border-top: none;
            border-bottom-right-radius: 15px;
            border-bottom-left-radius: 15px;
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
            top: 69.3%;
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
        }
        
        .type{
            color:#7a7a7a;
            font-size:12px;
        }
        
        .title{
            font-weight: 300;
            font-size:18px;
            margin-top:15px;
            margin-bottom: 9px;
            height: 65px;
        }

        .card-info{
            padding:10px;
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
    </style>
</head>
<body>
    <div class="deal-container">
        <h1>Get the finest deals on everything with exciting discounts and coupon codes</h1>
        <div class="deal-content">
            <!-- Sidebar -->
            <div class="sidebar">
                <h3>Filter</h3>
                <div class="filter-group">
                    <strong>Sort By</strong>
                    <label><input type="radio" name="sort"> Clicks</label>
                    <label><input type="radio" name="sort" checked> Date</label>
                    <label><input type="radio" name="sort"> Title</label>
                    <label><input type="radio" name="sort"> Views</label>
                </div>

                <div class="filter-group">
                    <strong>Deal Mode</strong>
                    <label><input type="checkbox"> Online</label>
                    <label><input type="checkbox"> In Store</label>
                </div>

                <div class="filter-group">
                    <strong>Discount Type</strong>
                    <label><input type="checkbox"> % off</label>
                    <label><input type="checkbox"> $ off</label>
                    <label><input type="checkbox"> Buy X get Y Free</label>
                    <label><input type="checkbox"> Cashback</label>
                    <label><input type="checkbox"> Reward Points</label>
                    <label><input type="checkbox"> Free Shipping</label>
                    <label><input type="checkbox"> Competition </label>
                </div>
            </div>
            <!-- Content -->
            <div class="content">
                <div class="tabs">
                    <button class="tab-active">All</button>
                    <button class="tab">Sales</button>
                    <button class="tab">Coupons</button>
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

                    @foreach($coupons as $coupon)
                    <div class="coupon-card">
                        <div class="coupon">
                            <div class="card-top">
                                <span class="tag">{{ $coupon->category }}</span>
                                <i class="fa-regular fa-heart heart"></i>
                                <img src="{{ asset('storage/'.$coupon->image) }}" width="100">
                            </div>
                            <div class="card-body">
                                <span class="type">{{ $coupon->type }}</span>
                                <h4 class="title">{{ $coupon->description }}</h4>
                            </div>
                        </div>
                        <div class="card-info">
                            <div class="info">
                                <i class="fa-solid fa-location-dot"></i> {{ $coupon->location }}
                            </div>
                            <div class="info">
                                <i class="fa-regular fa-calendar"></i> 
                                Expires In {{ $coupon->expires_in }} days
                            </div>
                            <button class="show-btn" data-code="{{ $coupon->code }}">
                                Show Code
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>  
            </div>
        </div>
    </div>    
</body>
</html>

<script>
    document.querySelectorAll('.show-btn').forEach(button => {
    button.addEventListener('click', function() {
        alert("Coupon Code: " + this.dataset.code);
    });
});
</script>

@include('layout.footer')