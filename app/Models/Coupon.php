<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'coupons';

    protected $fillable = [
        'category',
        'type',
        'description',
        'location',
        'code',
        'status',
        'expires_in',
        'image'
    ];
}