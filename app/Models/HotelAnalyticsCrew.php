<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsCrew extends Model
{
    protected $table = 'b0563_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'active_crew', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
