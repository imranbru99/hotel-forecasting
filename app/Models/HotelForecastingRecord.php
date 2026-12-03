<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingRecord extends Model
{
    protected $table = 'b0593_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'money_amount', 'condition_note', 'renewal_on'];

    protected $casts = ['checked_in' => 'boolean', 'money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
