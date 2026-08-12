<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Store;

class StoresController extends Controller
{
    public function index(){
        $physical_store = Store::all();
    return view('Admin.adminstore', compact('physical_store'));
    }

    // Show form
    public function create()
    {
        return view('admin.store.create');
    }

    // Save data
    public function store(Request $request)
    {
        // validation
        $request->validate([
            'name' => 'required',
            'image' => 'required|image',
            'type' => 'required'
        ]);

        // image upload
        $image = $request->file('image');
        $imageName = time().'.'.$image->extension();
        $image->move(public_path('uploads'), $imageName);

        // save
        Store::create([
            'name' => $request->name,
            'image' => 'uploads/'.$imageName,
            'type' => $request->type
        ]);

        return redirect()->route('adminstore')->with('success', 'Store Added Successfully!');
    }

    public function edit($id)
    {
        $store = Store::find($id);

        return view('Admin.store.edit', compact('store'));
    }

    public function update(Request $request, $id)
    {
        $store = Store::find($id);

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('uploads'), $imageName);

            $store->image = 'uploads/'.$imageName;
        }

        $store->name = $request->name;
        $store->type = $request->type;

        $store->save();

        return redirect()->route('adminstore')->with('success', 'Store Updated!');
    }

    public function destroy($id)
    {
        $store = Store::find($id);

        if($store){
            // delete image (optional but good practice)
            if(file_exists(public_path($store->image))){
                unlink(public_path($store->image));
            }

            $store->delete();
        }

        return redirect()->route('adminstore')->with('success', 'Store Deleted Successfully!');
    }
}