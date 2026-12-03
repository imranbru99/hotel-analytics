<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsParty extends Model
{
    protected $table = 'b0563_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'opened_on', 'handler_name', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
