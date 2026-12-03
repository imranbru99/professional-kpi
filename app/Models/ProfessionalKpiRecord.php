<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiRecord extends Model
{
    protected $table = 'b0622_record';

    protected $fillable = ['matter_code', 'client_name', 'tax_amount', 'balance_due', 'approved_flag', 'condition_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
