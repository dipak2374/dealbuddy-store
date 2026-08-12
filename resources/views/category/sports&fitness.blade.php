@include('layout.header')
@include('layout.categories-slider')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports & Fitness</title>
    <style>
        .sports-container{
            max-width: 1320px;
            margin: 0 auto;
        }

        h1{
            font-weight: 600;
            font-size: 26px;
            margin: 0;
            padding-bottom: 6px;
        }

        p{
            font-size: 17px;
            margin: 0;
            color: ;
            padding-bottom: 20px;
            line-height: 1.8;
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
    </style>
</head>
<body>
    <div class="sports-container">
        <h1>Sport & Fitness Deals</h1>
        <p>Sport and Fitness Deals and Promo Codes. Have you been searching for the perfect gym outfit or gym itself? Or how about some new running shoes so you can keep training. Take a look at the great offers and save.</p>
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
        </div>
    </div>    
</body>
</html>

@include('layout.footer')