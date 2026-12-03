<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsRecord extends Model
{
    protected $table = 'b0563_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'opened_on', 'source_name', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean', 'opened_on' => 'date'];
}
