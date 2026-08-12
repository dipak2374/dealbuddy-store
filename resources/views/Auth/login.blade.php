@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .login-container{
            max-width: 500px;
            margin: 40px auto;
            padding: 40px; 
            border-radius: 10px; 
            border: 1px solid rgba(0, 0, 0, .15);
        }

        .login-container h2{
            text-align: center;
            margin-bottom: 24px;
        }

        .error-message{
            color: red;
            margin-bottom: 16px;
        }

        .form-group{
            margin-bottom: 16px;
        }

        .form-group input{
            width: 100%;
            height: 50px;
            padding: 8px;
            margin: 16px 0;
            margin-top:4px;
            border-radius: 14px;
            border: none;
            background: #f5f5f5;
        }

        .form-group input::placeholder{
            color: #000000;
            font-size: 18px;
        }

        .btn-login{
            width: 100%;
            padding: 10px 0;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 17.6px;
            cursor: pointer;
        }

        .btn-login:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000;
        }

    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login to DealBuddy</h2>
        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email *" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password *" required>
            </div>
            <div class="form-group" style="text-align:right;">
                <a href="{{ route('password.request') }}" style="font-size: 0.95em;">Forgot Password?</a>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        <div style="margin-top: 24px; text-align:center;">
            <span>Don't have an account?</span> <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</body>
</html>

@include('layout.footer')