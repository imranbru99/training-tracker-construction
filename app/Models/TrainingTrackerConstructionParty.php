<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionParty extends Model
{
    protected $table = 'b0248_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'since_on', 'credit_ok', 'channel_name'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date', 'credit_ok' => 'boolean'];
}
