<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingParty extends Model
{
    protected $table = 'b0593_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'quantity_count', 'source_name', 'sequence_no'];

    protected $casts = [];
}
