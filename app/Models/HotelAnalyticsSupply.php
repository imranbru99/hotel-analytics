<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelAnalyticsSupply extends Model
{
    protected $table = 'b0563_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'contract_until', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
