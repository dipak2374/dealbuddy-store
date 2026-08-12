<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class AdminUserController extends Controller
{

    public function adminUser()
    {
        $users = User::orderBy('id','asc')->paginate(5);

        $totalUsers = User::count();
        $adminsCount = User::where('role','admin')->count();
        $normalCount = User::where('role','user')->count();
        $activeCount = User::where('status','active')->count();
        $inactiveCount = User::where('status','inactive')->count();

        return view('Admin.adminuser', compact(
            'users',
            'totalUsers',
            'adminsCount',
            'normalCount',
            'activeCount',
            'inactiveCount'
        ));
    }


    public function create()
    {
        return view('Admin.adminuser-create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable',
            'password' => 'required|min:6|confirmed',
            'role' => 'required',
            'status' => 'required'
        ]);

        $data['referral_code'] = strtoupper(Str::random(6));

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars','public');
        }

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('Admin.user')->with('success','User Created');
    }


    public function edit(User $user)
    {
        return view('Admin.adminuser-edit', compact('user'));
    }


    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'phone'=>'nullable',
            'role'=>'required',
            'status'=>'required'
        ]);

        if ($request->hasFile('avatar')) {

            if($user->avatar){
                Storage::disk('public')->delete($user->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars','public');
        }

        $user->update($data);

        return redirect()->route('Admin.user')->with('success','User Updated');
    }


    public function destroy(User $user)
    {
        if($user->avatar){
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('Admin.user')->with('success','User Deleted');
    }

}