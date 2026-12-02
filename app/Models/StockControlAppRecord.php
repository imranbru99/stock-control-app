<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppRecord extends Model
{
    protected $table = 'b0003_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'sold_on', 'handler_name'];

    protected $casts = ['sold_on' => 'date'];
}
