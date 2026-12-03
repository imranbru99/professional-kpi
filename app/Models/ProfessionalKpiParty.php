<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiParty extends Model
{
    protected $table = 'b0622_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'channel_name', 'tax_amount', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
