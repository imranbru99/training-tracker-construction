<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerConstructionSupply extends Model
{
    protected $table = 'b0248_supply';

    protected $fillable = ['item_name', 'lead_days', 'min_order', 'contract_until', 'warehouse_name', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
