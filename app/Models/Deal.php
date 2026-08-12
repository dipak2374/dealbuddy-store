<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    // If your table is not 'deals', specify:
    protected $table = 'deals';
    protected $fillable = [
        'category',
        'type',
        'description',
        'location',
        'status',
        'expires_in',
        'image'
    ];
}

