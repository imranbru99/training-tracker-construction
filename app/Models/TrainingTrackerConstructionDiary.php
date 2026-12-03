<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionDiary extends Model
{
    protected $table = 'b0248_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'public_flag', 'happened_on', 'closed_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date', 'closed_flag' => 'boolean'];
}
