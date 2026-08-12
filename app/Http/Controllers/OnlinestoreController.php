<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class OnlinestoreController extends Controller
{
    public function index()
    {
        $online_store = Store::where('type', 'online')->get();

        return view('store-online', compact('online_store'));
    }
}