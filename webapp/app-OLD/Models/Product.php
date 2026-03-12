<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['added_by','additional_details','serial_number','accessory_ids','condition_id','size_id','style_id','product_model_id','brand_id','category','name', 'slug', 'model', 'price', 'sale_price', 'quantity', 'tax', 'short_description', 'description', 'approved', 'deleted'];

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
