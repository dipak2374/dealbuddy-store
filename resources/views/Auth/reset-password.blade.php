@include('layout.header')

<style>
    .reset-card {
        max-width: 420px;
        margin: 48px auto 60px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        padding: 40px 32px 32px 32px;
        text-align: center;
        position: relative;
    }
    .reset-title {
        font-size: 2rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 18px;
    }
    .reset-desc {
        font-size: 1.1rem;
        color: #444;
        margin-bottom: 24px;
    }
    .reset-input {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 1rem;
        margin-bottom: 18px;
        background: #f7f7f7;
    }
    .reset-btn {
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
    .reset-btn:hover {
        background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        color: #000;
    }
</style>

<div class="reset-card">
    <div class="reset-title">Reset Password</div>
    <div class="reset-desc">Enter your new password below to reset your account password.</div>
    <form method="POST" action="#">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="password" name="password" class="reset-input" placeholder="New Password" required>
        <input type="password" name="password_confirmation" class="reset-input" placeholder="Confirm Password" required>
        <button type="submit" class="reset-btn">Reset Password</button>
    </form>
</div>

@include('layout.footer')
