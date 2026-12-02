<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppParty extends Model
{
    protected $table = 'b0003_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'contact_name', 'approved_flag'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'approved_flag' => 'boolean'];
}
