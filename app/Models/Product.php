<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $casts =  [
        'fabric_colors' => 'array',
        'launch_date' => 'date',
        'images' => 'array'
    ];

    public function inventories(){
        return $this->hasMany(Inventory::class);
    }



}
