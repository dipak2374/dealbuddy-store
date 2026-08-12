<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class couponController extends Controller
{
    // LIST PAGE
    public function coupons()
    {
        $coupons = Coupon::all();
        return view('Admin.admindeals_coupon', compact('coupons'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('Admin.admindeals_coupon-create');
    }

    // STORE DATA
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'type' => 'required',
            'description' => 'required',
            'location' => 'required',
            'code' => 'required',
            'status' => 'required',
            'expires_in' => 'required|date',
            'image' => 'nullable|image'
        ]);

        $coupon = new Coupon();

        $coupon->category = $request->category;
        $coupon->type = $request->type;
        $coupon->description = $request->description;
        $coupon->location = $request->location;
        $coupon->code = $request->code;
        $coupon->status = $request->status;
        $coupon->expires_in = $request->expires_in;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('coupons', 'public');
            $coupon->image = $path;
        }

        $coupon->save();

        return redirect()->route('admincoupon')->with('success', 'Coupon Created!');
    }
}