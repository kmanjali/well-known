<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisionProductSet extends Model
{
    use HasFactory;
    protected $fillable = ['product_set_id', 'display_name', 'location', 'resource_name'];
}
