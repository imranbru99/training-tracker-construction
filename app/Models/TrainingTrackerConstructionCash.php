<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionCash extends Model
{
    protected $table = 'b0248_cash';

    protected $fillable = ['payer_name', 'net_amount', 'method_name', 'chase_on', 'late_fee', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
