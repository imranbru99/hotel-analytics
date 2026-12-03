<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsCash extends Model
{
    protected $table = 'b0563_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'method_name', 'reference_code', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
