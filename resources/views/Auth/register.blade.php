
@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DealBuddy Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        } */

        .register-container {
            max-width: 570px;
            padding: 40px;
            border-radius: 10px;
            margin: 30px auto;
            border: 1px solid rgba(0, 0, 0, .15);
            background-color: var(--whiteColor);
        }

        h2 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 60px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 30px;
            flex: 1;
        }

        label {
            font-size: 15px;
            display: block;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #f0f0f0;
            font-size: 14px;
        }

        .form-group input::placeholder{
            color: #6c757d;
            font-size: 18px;
        }

        .small-text {
            font-size: 14px;
            color: #6c757d;
            margin-top: 6px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
        }

        .checkbox-group input {
            width: 16px;
            height: 16px;
        }

        .checkbox-group a {
            color: #1abc9c;
            text-decoration: none;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }

        .register-btn:hover {
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000000;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: #1abc9c;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>New to DealBuddy? Register here.</h2>

    <form action="{{ route('register') }}" method="POST">
    @csrf
        <div class="form-row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="Enter your first name *" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Enter your last name *" required>
            </div>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Enter your phone number *" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email *" required>
            <p class="small-text">
                Please double check the e-mail address you have entered. It is our main medium to communicate with you. It also serves as your unique username.
            </p>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password *" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Confirm password *" required>
        </div>

        <div class="form-group">
            <label>Referral Code</label>
            <input type="text" name="referral_code" placeholder="Enter a friend's referral code (optional)">
        </div>

        <div class="form-group" style="padding:6px 14px 6px 42px;display:flex;align-items:center;gap:8px;">
            <input type="file" name="avatar" accept="image/*">
            @error('avatar') <small style="color: red; display:block;">{{ $message }}</small> @enderror
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="terms" required>
            <span>
                I agree to DealBuddy 
                <a href="#">Terms of Use</a> and 
                <a href="#">Privacy Policy</a>.
            </span>
        </div>

        <button type="submit" class="register-btn">Register</button>

        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>

    </form>
</div>

</body>
</html>

@include('layout.footer')