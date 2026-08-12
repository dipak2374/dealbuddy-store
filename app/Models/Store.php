<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $table = 'physical_store';
    protected $fillable = ['name', 'image', 'type'];
}