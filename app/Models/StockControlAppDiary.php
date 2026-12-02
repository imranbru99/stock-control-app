<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppDiary extends Model
{
    protected $table = 'b0003_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'closed_flag', 'witness_name', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
