<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['added_by','additional_details','serial_number','accessory_ids','condition_id','size_id','style_id','product_model_id','brand_id','category','name', 'slug', 'model',
        'price',
        'base_price',
        'min_price',
        'max_price',
        'conditions',
        'has_original_bill',
        'has_auth_card',
        'has_dust_bag',
        'has_box',
        'serial_missing',
        'strap_missing',
        'hardware_broken',
        'interior_stain',
        'odor_damage',
        'age_group',
        'purchased_year',
    'sale_price', 'quantity', 'tax', 'short_description', 'description', 'approved', 'deleted'];

    protected $casts = [
        'has_original_bill' => 'boolean',
        'has_auth_card'     => 'boolean',
        'has_dust_bag'      => 'boolean',
        'has_box'           => 'boolean',
        'serial_missing'    => 'boolean',
        'strap_missing'     => 'boolean',
        'hardware_broken'   => 'boolean',
        'interior_stain'    => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }
    public function vendor()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function embedding()
    {
        return $this->hasOne(ProductEmbedding::class);
    }

}
