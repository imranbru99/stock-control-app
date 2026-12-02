<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockControlAppCrew extends Model
{
    protected $table = 'b0003_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'active_crew', 'station_name', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
