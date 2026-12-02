<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppCash extends Model
{
    protected $table = 'b0003_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'net_amount', 'paid_amount', 'method_name'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
