<?php

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\dealController;
use App\Http\Controllers\indexController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\PhysicalstoreController;
use App\Http\Controllers\OnlinestoreController;
use App\Http\Controllers\couponController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Admin\StoresController;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Coupon;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('index');
})->name('index');


Route::get('/', [indexController::class, 'index'])->name('index');

Route::get('/deals', [dealController::class, 'index'])->name('deals');
Route::get('/coupons', [dealController::class, 'index'])->name('coupons');

Route::get('/store', function () {
    return view('store');
})->name('store');

Route::get('/store-online', function () {
    return view('store-online');
})->name('store-online');

Route::get('/store-physical', function () {
    return view('store-physical');
})->name('store-physical');

Route::get('/map', function () {
    return view('map');
})->name('map');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact-store', [contactController::class, 'store'])->name('contact.store');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', function () {
    return view('Auth.login');
})->name('login');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');


Route::get('/register', function () {
    return view('Auth.register');
})->name('register');


Route::get('/terms', function () {
    return view('tearms');
})->name('terms');

Route::get('/private', function () {
    return view('private');
})->name('private');

Route::get('/how-it-work', function () {
    return view('how-it-work');
})->name('how-it-work');

Route::get('/categories', function () {
    return view('categories');
})->name('categories');
    
Route::get('/business', function () {
    return view('business');
})->name('business');
    
Route::get('/nz-prime', function () {
    return view('nz-prime');
})->name('nz-prime');

Route::get('/blogs', function () {
    return view('blogs');
})->name('blogs');

// All stores
Route::get('/store', [StoreController::class, 'index'])->name('store');

// Only online
Route::get('/store-online', [OnlinestoreController::class, 'index'])->name('store-online');

// Only physical
Route::get('/store-physical', [PhysicalstoreController::class, 'index'])->name('store-physical');
        
                                                            // categories


Route::get('/travel', function () {
    $deals = deal::where('category','travel')->get();
    $coupons = Coupon::where('category','travel')->get();
    return view('category.travel', compact('deals','coupons'));
})->name('travel');
            
Route::get('/broadband', function () {
    return view('category.broadband');
})->name('broadband');
    
Route::get('/sports&fitness', function () {
    return view('category.sports&fitness');
})->name('sports&fitness');
        
Route::get('/food', function () {
    return view('category.food');
})->name('food');
            
Route::get('/fashion', function () {
    return view('category.fashion');
})->name('fashion');
                
Route::get('/home&living', function () {
    return view('category.home&living');
})->name('home&living');
                    
Route::get('/health&beauty', function () {
    return view('category.health&beauty');
})->name('health&beauty');
                        
Route::get('/automotive', function () {
    return view('category.automotive');
})->name('automotive');
                            
Route::get('/technology&electrical', function () {
    return view('category.technology&electrical');
})->name('technology&electrical');

Route::get('/activities', function () {
    return view('category.activities');
})->name('activities');
    
Route::get('/stationary', function () {
    return view('category.stationary');
})->name('stationary');
        
                                                            // Login & Register
        
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
        
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login')->with('success', 'Logged out successfully!');
})->name('logout');

Route::get('/forgot-password', function () {
    return view('Auth.forget-password');
})->name('password.request');

Route::get('/reset-password/{token}', function ($token) {
    return view('Auth.reset-password', ['token' => $token]);
})->name('password.reset');

Route::post('/forgot-password', function () {
    $request = request();
    $request->validate(['email' => 'required|email']);
    // Here you would generate/send OTP and email
    // For now, just redirect to OTP page
    session(['otp_email' => $request->email]);
    return redirect()->route('otp.email');
})->name('password.email');

Route::post('/otp-email', function () {
    $request = request();
    $request->validate(['otp' => 'required']);
    // Here you would verify the OTP
    // For now, just redirect to reset-password page
    return redirect()->route('password.reset', ['token' => 'dummy-token']);
})->name('otp.verify');

Route::get('/otp-email', function () {
    return view('Auth.otp-email');
})->name('otp.email');

Route::post('/reset-password/{token}', function ($token) {
    $request = request();
    $request->validate([
        'password' => 'required|confirmed|min:6',
    ]);
    // Here you would update the user's password
    // For now, just redirect to login page with success message
    return redirect()->route('login')->with('status', 'Password reset successful!');
})->name('password.update');

Route::get('/referral', function () {
    return view('referral-code');
})->name('referral');

Route::get('/referral-code', function () {
    return view('referral-code', [
        'referral_code' => Auth::check() ? Auth::user()->referral_code : null
    ]);
})->name('referral.code');


                                                            // Admin Routes
Route::get('/dashboard', function () {
    $users = \App\Models\User::all();
    $totalUsers = $users->count();
    $deals = \App\Models\Deal::all();
    $totaldeals = $deals->count();
    $store = \App\Models\Store::all();
    $totalstore = $store->count();
    return view('Admin.dashboard', compact('totalUsers', 'users', 'totalDeals', 'deals', 'totalStore', 'store'));
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('Admin.dashboard');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Route::get('/admincontact', function () {
//     return view('Admin/admincontact');
// })->name('admincontact');

Route::get('/admincoupon', function () {
    return view('Admin/admindeals_coupon');
})->name('admincoupon');

Route::get('/adminsales', function () {
    return view('Admin/admindeals_sales');
})->name('adminsales');

Route::get('/adminstore', function () {
    $physical_store = Store::all();
    return view('Admin.adminstore', compact('physical_store'));
});

Route::get('/adminstore-physical', function () {
    return view('Admin/adminstore-physical');
})->name('adminstore-physical');

Route::get('/adminstore-online', function () {
    return view('Admin/adminstore-online');
})->name('adminstore-online');

Route::get('/adminprofile', function () {
    return view('Admin/adminprofile');
})->name('adminprofile');


Route::get('/adminuser', [AdminUserController::class,'adminUser'])->name('Admin.user');
Route::get('/adminuser/create', [AdminUserController::class,'create'])->name('Admin.user.create');
Route::post('/adminuser/store', [AdminUserController::class,'store'])->name('Admin.user.store');
Route::get('/adminuser/{user}/edit', [AdminUserController::class,'edit'])->name('Admin.user.edit');
Route::put('/adminuser/{user}', [AdminUserController::class,'update'])->name('Admin.user.update');
Route::delete('/adminuser/{user}', [AdminUserController::class,'destroy'])->name('Admin.user.destroy');

Route::get('/adminsales', [dealController::class, 'adminsales'])->name('adminsales');
Route::get('/admin/sales/create', [dealController::class,'create'])->name('Admin.sales.create');
Route::post('/admin/sales/store', [dealController::class,'store'])->name('Admin.sales.store');
Route::get('/admin/sales/{id}/edit', [dealController::class,'edit'])->name('Admin.sales.edit');
Route::put('/admin/sales/{id}', [dealController::class,'update'])->name('Admin.sales.update');
Route::delete('/admin/sales/{sale}', [dealController::class,'destroy'])->name('Admin.sales.destroy');

Route::get('/admincoupon', [couponController::class, 'coupons'])->name('admincoupon');
Route::get('/admin/coupon/create', [couponController::class,'create'])->name('Admin.coupon.create');
Route::post('/admin/coupon/store', [couponController::class,'store'])->name('Admin.coupon.store');
Route::get('/admin/coupon/{id}/edit', [couponController::class,'edit'])->name('Admin.coupon.edit');
Route::put('/admin/coupon/{id}', [couponController::class,'update'])->name('Admin.coupon.update');
Route::delete('/admin/coupon/{coupon}', [couponController::class,'destroy'])->name('Admin.coupon.destroy');

Route::get('/adminstore', [StoresController::class, 'index'])->name('adminstore');
Route::get('/admin/store/create', [StoresController::class, 'create'])->name('Admin.store.create');
Route::post('/admin/store/store', [StoresController::class, 'store'])->name('store.save');
Route::get('/admin/store/{id}/edit', [StoresController::class, 'edit'])->name('Admin.store.edit');
Route::put('/admin/store/{id}', [StoresController::class, 'update'])->name('Admin.store.update');
Route::delete('/admin/store/{store}', [StoresController::class, 'destroy'])->name('Admin.store.destroy');

Route::get('/admin/contact', [ContactController::class, 'index'])->name('admincontact');
Route::get('/admincontact', function () {
    $contacts = Contact::all();

    return view('Admin.admincontact', compact('contacts'));
})->name('admincontact');