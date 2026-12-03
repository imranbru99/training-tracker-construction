<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionRecord extends Model
{
    protected $table = 'b0248_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'handler_name', 'condition_note', 'source_name'];

    protected $casts = [];
}
