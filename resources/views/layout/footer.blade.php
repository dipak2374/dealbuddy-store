@include('layout.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-box">
                <h3><img src="{{ asset('images/dealbuddy.png') }}" alt="Dealbuddy Logo"></h3>
                <p>
                    Dealbuddy aims to help customers discover new experiences and products at the lowest possible prices – supporting local businesses to thrive.
                </p><br>
                <p>
                    Let's find your perfect deal !!
                </p>
                <div class="apps-url">
                    <div class="app">
                        <a href="https://apps.apple.com/nz/app/myDealBuddy/id1626704149" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/app-store.png') }}" alt=""></a>
                    </div>
                    <div class="play">
                        <a href="https://play.google.com/store/apps/details?id=com.mydealbuddy" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/google-play.png') }}" alt=""></a>
                    </div>
                </div>
            </div>
    
            <div class="footer-box">
                <h4>Quick Links</h4>
                <ul>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('index') }}"> Home</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('about') }}"> About Us</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('contact') }}"> Contact Us</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a> FAQs</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('blogs') }}"> Blogs</a></li>
                </ul>
            </div>
    
            <div class="footer-box">
                <h4>General</h4>
                <ul>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('categories') }}"> Categories</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('store') }}"> Stores</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('deals') }}"> Deals</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('map') }}"> Map</a></li>
                    <li><img src="{{ asset('images/arrow.png') }}" alt=""><a href="{{ route('nz-prime') }}"> NZ Price Comparison Sites</a></li>
                </ul>
            </div>
    
            <div class="footers-box">
                <h3><img src="{{ asset('images/face.png') }}" alt=""></h3>
            </div>
        </div>
    
        <div class="footer-text">
            <div class="footer-mideal">
                <div class="text">
                    <p>Third-party trademarks are the property of their respective third-party owners. Presence of a third-party trademark does not mean that dealbuddy has any relationship with that third-party or that the third-party endorses dealbuddy or its services.</p>
                </div>
                <div class="footer-bottom">
                    <div class="deal">
                        <p>© 2026 Dealbuddy. All rights reserved.</p>
                    </div>
                    <div class="demo"></div>
                    <div class="terms">
                        <h4><a href="{{ route('terms') }}" style="margin-right: 10px;">Terms of use </a> | <a href="{{ route('private') }}" style="margin-left: 10px;"> Private Policy</a></p></h4>
                    </div>
                    <div class="social">
                        <a href="https://www.facebook.com/" target="_blank"><img src="{{ asset('images/Facebook.png') }}" alt="Facebook"></a>
                        <a href="https://www.instagram.com/" target="_blank"><img src="{{ asset('images/instagram.png') }}" alt="Instagram"></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>