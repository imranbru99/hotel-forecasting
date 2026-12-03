<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelForecastingCrew extends Model
{
    protected $table = 'b0593_crew';

    protected $fillable = ['crew_name', 'phone_no', 'active_crew', 'skill_name', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
