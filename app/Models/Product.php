<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, softDeletes;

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
