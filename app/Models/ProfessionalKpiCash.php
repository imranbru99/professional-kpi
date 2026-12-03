<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiCash extends Model
{
    protected $table = 'b0622_cash';

    protected $fillable = ['money_title', 'paid_amount', 'money_state', 'reference_code', 'chase_on', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
