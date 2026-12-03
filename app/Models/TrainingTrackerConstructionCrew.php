<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionCrew extends Model
{
    protected $table = 'b0248_crew';

    protected $fillable = ['role_title', 'hired_on', 'hours_week', 'skill_name', 'review_on', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
