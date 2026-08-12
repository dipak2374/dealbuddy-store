<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;
use App\Models\Coupon;

class indexController extends Controller
{
    public function index()
    {
        $deals = Deal::latest()->take(9)->get();
        $coupons = Coupon::latest()->limit(2)->get();
        return view('index', compact('deals', 'coupons'));
    }
}
