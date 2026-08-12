@include('layout.header')

<style>
    .forgot-card {
        max-width: 420px;
        margin: 48px auto 60px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        padding: 40px 32px 32px 32px;
        text-align: center;
        position: relative;
    }
    .forgot-title {
        font-size: 2rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 18px;
    }
    .forgot-desc {
        font-size: 1.1rem;
        color: #444;
        margin-bottom: 24px;
    }
    .forgot-input {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 1rem;
        margin-bottom: 18px;
        background: #f7f7f7;
    }
    .forgot-btn {
        padding: 12px 36px;
        width: 100%;
        border-radius: 8px;
        background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
        color: #fff;
        border: none;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        margin-top: 8px;
        transition: background 0.2s;
    }
    .forgot-btn:hover {
        background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        color: #000;
    }
    .forgot-status {
        color: #1abc9c;
        font-size: 1rem;
        margin-bottom: 12px;
    }
</style>

<div class="forgot-card">
    <div class="forgot-title">Forgot Password?</div>
    <div class="forgot-desc">Enter your email address and we'll send you a link to reset your password.</div>
    @if(session('status'))
        <div class="forgot-status">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <input type="email" name="email" class="forgot-input" placeholder="Enter your email" required>
        <button type="submit" class="forgot-btn">Submit</button>
    </form>
    <div>
        and remember your password? <a href="{{ route('login') }}" style="color: #12c722    ; text-decoration: none;">Login here</a>
    </div>
</div>

@include('layout.footer')
<!-- @include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <style>
        .forget-container {
            max-width: 400px;
            margin: 40px auto;
            padding: 40px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, .15);
        }
    </style>
</head>
<body>
    <div class="forget-container">
        <h1>Forget Password</h1>
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label><br>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Send Password Reset Link</button>
        </form>
    </div>
</body>
</html>

@include('layout.footer') -->