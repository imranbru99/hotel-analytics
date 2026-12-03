<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsDiary extends Model
{
    protected $table = 'b0563_diary';

    protected $fillable = ['entry_title', 'owner_name', 'attachment_ref', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = [];
}
