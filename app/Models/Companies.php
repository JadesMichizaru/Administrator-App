<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Companies extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'owner_name',
        'owner_mobile',
        'owner_email',
        'contact_name',
        'contact_mobile',
        'contact_email',
        'is_active',
    ];

    public function products() {
        return $this->hasMany(Products::class, 'company_id', 'id');
    }
}
