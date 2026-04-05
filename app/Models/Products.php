<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categories;
use App\Models\Companies;
use App\Models\Reviews;

class Products extends Model
{
    protected $fillable = [
        'company_id',
        'category_id',
        'gtin',
        'name_en',
        'name_fr',
        'desc_en',
        'desc_fr',
        'brand',
        'origin',
        'gross_weight',
        'weight_unit',
        'is_hidden',
    ];

    public function categories() {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function companies() {
        return $this->belongsTo(Companies::class, 'company_id');
    }

    public function reviews() {
        return $this->hasMany(Reviews::class, 'product_id', 'id');
    }
}
