<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiDiary extends Model
{
    protected $table = 'b0622_diary';

    protected $fillable = ['owner_name', 'attachment_ref', 'minutes_spent', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
