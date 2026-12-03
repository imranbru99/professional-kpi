<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalKpiCrew extends Model
{
    protected $table = 'b0622_crew';

    protected $fillable = ['crew_name', 'active_crew', 'overtime_ok', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
