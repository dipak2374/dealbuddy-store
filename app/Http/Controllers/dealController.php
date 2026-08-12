<?php

namespace App\Http\Controllers;
use App\Models\Deal;
use App\Models\Coupon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class dealController extends Controller
{
    public function index()
    {
        $deals = Deal::all();
        $coupons = Coupon::all();

        return view('deals', compact('deals', 'coupons'));
    }   

    public function adminsales()
    {
        $sales = Deal::paginate(10);   // instead of all()
        return view('Admin.admindeals_sales', compact('sales'));
    }

    public function create()
    {
        return view('Admin.admindeals_sales-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'type' => 'required',
            'description' => 'required',
            'location' => 'required',
            'status' => 'required',
            'expires_in' => 'required',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sales','public');
        }

        Deal::create([
            'category' => $request->categories,
            'type' => $request->type,
            'description' => $request->description,
            'location' => $request->location,
            'status' => $request->status,
            'expires_in' => $request->expires_in,
            'image' => $imagePath
        ]);

        return redirect()->route('adminsales')->with('success','Sale Added Successfully');
    }


    public function edit($id)
    {
        $sale = Deal::findOrFail($id);
        return view('Admin.admindeals_sale-edit', compact('sale'));
    }

    public function update(Request $request, $id)
    {
        $sale = Deal::findOrFail($id);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sales','public');
            $sale->image = $imagePath;
        }

        $sale->category = $request->category;
        $sale->type = $request->type;
        $sale->description = $request->description;
        $sale->location = $request->location;
        $sale->expires_in = $request->expires_in;

        $sale->save();

        return redirect()->route('adminsales')->with('success','Sale Updated Successfully');
    }

    public function destroy($id)
    {
        $sale = Deal::findOrFail($id);

        if($sale->image){
            Storage::disk('public')->delete($sale->image);
        }

        $sale->delete();

        return redirect()->route('adminsales')->with('success','Sale deleted successfully');
    }

    public function travel()
    {
        $deals = Deal::all(); 
        return view('category.travel',compact('deals'));
    }
}
