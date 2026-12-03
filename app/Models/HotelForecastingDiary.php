<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingDiary extends Model
{
    protected $table = 'b0593_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'severity', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
