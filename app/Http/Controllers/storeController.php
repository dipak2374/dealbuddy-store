<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class storeController extends Controller
{

    public function index()
    {
        $online_store = Store::where('type', 'online')->get();
        $physical_store = Store::where('type', 'physical')->get();

        return view('store', compact('online_store', 'physical_store'));
    }
}
