@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - DealBuddy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            color: hsl(0, 0%, 0%);
            font-family: 'Trebuchet MS', Helvetica, sans-serif;
        }

        .about-container {
            max-width: 1320px;
            margin: auto;
            padding: 20px;
        }

        .page-title {
            margin-top: 20px;
            font-size: 30px;
        }

        .section {
            margin-top: 40px;
            text-align: center;
        }

        .section h3 {
            font-size: 30px;
            margin-bottom: 5px;
            text-decoration: underline;
        }

        .section h4 {
            margin-top: 25px;
        }

        .center-heading {
            font-weight: bold;
            text-align: center;
        }

        .center-text {
            text-align: center;
        }

        .bold-text {
            font-weight: bold;
        }

        p {
            font-size: 17px;
            line-height: 1.3;
            color: #000;
        }

        hr {
            width: 100%;
            margin: 15px auto;
            border: 0.5px solid #999;
        }
    </style>
</head>
<body>
    <div class="about-container">
        <h1 class="page-title">About Us</h1>
        <div class="section">
            <p class="center-heading">Welcome to dealbuddy.co.nz !</p>
            <hr>
            <p>dealbuddy is a 100% Kiwi-owned company that offers a wide array of money-saving discount codes and promotions available all over New Zealand.</p>
            <p>It’s easy to spend money shopping. But getting the most value is a different story.</p>
            <p>Our goals is to empower Kiwis to be able to shop efficiently, get the best deals for anything they need and get the bang for their hard earned buck.</p>
            <p>We champion local businesses – and know that people like to grab a deal, so dealbuddy offers a way for customers to get the most out of shopping local, while offering vendors a way to showcase what they do in a cost-effective way..</p>
        </div>
        <hr>

        <div class="section">
            <h3>Our Team</h3>
            <p class="center-text"><b>We are based locally in Hamilton, Waikato.</b></p>
            <p>dealbuddy is made up of a diverse bunch of curious and passionate Waikato souls who, like you, want to find great deals – and we want others to have that same sense of community wherever you live.</p>
            <p>Our aim is to deliver value for money, for both customers and businesses.</p>
            <p>We come from technology and customer service backgrounds, so we have the back-end tech stuff sorted. <p>
            <p>Finding ways to help our local community has been long sprouting in our hearts. We began by starting an e-commerce shop specially for New Zealand-made products (https://madeinNZ.co.nz) before launching this grassroots-community site dealbuddy.co.nz </p>
        </div><hr>

        <div class="section">
            <h3>Our Mission</h3>
            <p>Our mission is to deliver value – whether you are a customer or a business.  DealBuddy brings together the  best savings and discounts, offering great value for shopping – online or in-store.</p>
            <p>We want to create the most transparent, reliable and frictionless commerce ecosystem that creates life-changing experiences for kiwis.</p>
            <hr>
            <h4>Are you a customer?</h4>
            <p>The biggest problem we are trying to solve is providing real, working deals and coupons to you. We save you the time and energy you spend hunting for deals over the internet.</p>
            <p>On dealbuddy, all deals and coupons are uploaded by actual retailers or our admin team and updated on a regular basis, which guarantees both, the genuineness and functioning of coupons.</p>
            <hr>
            <h4>Are you an NZ based retailer?</h4>
            <p>We believe that local businesses are the heart of every community, and we work tirelessly to help these businesses expand their reach and attract new customers by spreading the word about their promotions.</p>
            <p>We are the most cost-effective marketing platform for businesses to offer deals or discounts. </p>
            <p>We’re dedicated to delivering innovative promotional media solutions including coupons, codes and cashback offers, to help you achieve your goals and help customers save more of their hard-earned money.</p>
        </div>
        <hr>

        <div class="section">
            <h3>Our Business Model</h3>
            <p>We're building a better way to shop, one that saves you time and money. We earn service fee from stores, when they advertise. We do not charge any commission.</p>
            <p class="bold-text">So let's find your perfect deal !!!</p>
        </div>
    </div>
</body>
</html>

@include('layout.footer')