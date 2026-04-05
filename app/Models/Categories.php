<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Categories extends Model
{
    protected $fillable = [
        'username',
        'name',
        'password',
    ];

    public function products() {
        return $this->hasMany(Products::class);
    }
}
