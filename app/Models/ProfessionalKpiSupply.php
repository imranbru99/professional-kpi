<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiSupply extends Model
{
    protected $table = 'b0622_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred', 'tax_number'];

    protected $casts = ['preferred' => 'boolean'];
}
