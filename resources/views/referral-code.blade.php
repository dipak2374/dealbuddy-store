@include('layout.header')

<style>
    .referral-card {
        max-width: 420px;
        margin: 48px auto 60px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        padding: 40px 32px 32px 32px;
        text-align: center;
        position: relative;
    }
    .referral-title {
        font-size: 2rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 18px;
    }
    .referral-desc {
        font-size: 1.1rem;
        color: #444;
        margin-bottom: 24px;
    }
    .referral-input {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 1rem;
        margin-bottom: 18px;
        background: #f7f7f7;
    }
    .referral-btn {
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
    .referral-btn:hover {
        background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        color: #000;
    }
</style>

<div class="referral-card">
    <div class="referral-title">Your Referral Code</div>
    @php
        $ownCode = isset($referral_code) ? $referral_code : (Auth::check() ? Auth::user()->referral_code : null);
        $usedCode = Auth::check() && Auth::user()->referral_code_used ? Auth::user()->referral_code_used : null;
    @endphp
    @if($ownCode)
        <div class="referral-desc">Share your referral code with friends!</div>
        <div style="font-size:1.5rem;font-weight:600;color:#1abc9c;margin-bottom:18px;">Your Code: {{ $ownCode }}</div>
        <button class="referral-btn" onclick="navigator.clipboard.writeText('{{ $ownCode }}')">Copy Code</button>
    @endif
    @if($usedCode)
        <div class="referral-desc" style="margin-top:24px;color:#555;">Referral code you used during registration:</div>
        <div style="font-size:1.2rem;font-weight:500;color:#03b465;margin-bottom:18px;">{{ $usedCode }}</div>
    @endif
    @if(!$ownCode && !$usedCode)
        <div class="referral-desc">Login to view your referral code.</div>
    @endif
</div>

@include('layout.footer')
