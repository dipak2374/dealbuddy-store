@include('layout.header')

<style>
    .otp-card {
        max-width: 420px;
        margin: 48px auto 60px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        padding: 40px 32px 32px 32px;
        text-align: center;
        position: relative;
    }
    .otp-title {
        font-size: 2rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 18px;
    }
    .otp-desc {
        font-size: 1.1rem;
        color: #444;
        margin-bottom: 24px;
    }
    .otp-input {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 1rem;
        margin-bottom: 18px;
        background: #f7f7f7;
        letter-spacing: 0.2em;
        text-align: center;
    }
    .otp-btn {
        padding: 12px 36px;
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
    .otp-btn:hover {
        background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        color: #000;
    }
    .otp-status {
        color: #1abc9c;
        font-size: 1rem;
        margin-bottom: 12px;
    }
</style>

<div class="otp-card">
    <div class="otp-title">Enter OTP</div>
    <div class="otp-desc">We've sent a one-time password (OTP) to your email. Please enter it below to verify your identity.</div>
    @if(session('status'))
        <div class="otp-status">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <input type="text" name="otp" class="otp-input" placeholder="Enter OTP" maxlength="6" required>
        <button type="submit" class="otp-btn">Verify OTP</button>
    </form>
</div>

@include('layout.footer')