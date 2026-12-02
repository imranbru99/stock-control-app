<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppSupply extends Model
{
    protected $table = 'b0003_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'next_delivery', 'preferred', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
