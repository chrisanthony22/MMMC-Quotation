<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'itemcode',
        'itemname',
        'uom',
        'unitprice',
        'sellingprice',
    ];

    protected $casts = [
        'unitprice' => 'decimal:2',
        'sellingprice' => 'decimal:2',
    ];
}