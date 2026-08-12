<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class PhysicalstoreController extends Controller
{
    public function index()
    {
        $physical_store = Store::where('type', 'physical')->get();

        return view('store-physical', compact('physical_store'));
    }
}
