<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingSupply extends Model
{
    protected $table = 'b0593_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'next_delivery', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
