<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingCash extends Model
{
    protected $table = 'b0593_cash';

    protected $fillable = ['money_title', 'net_amount', 'tax_amount', 'chase_on', 'late_fee', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
