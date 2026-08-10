<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pregnancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'mother_id',
        'pregnancy_number',
        'pregnancy_spacing_months',
        'hb_first_trimester',
        'hb_third_trimester',
        'lila_cm',
        'anc_visits',
        'iron_tablet_consumption',
        'hypertension_status',
        'tfu_cm',
        'gestational_age_weeks',
        'multiple_pregnancy',
        'infection_history',
    ];

    protected $casts = [
        'iron_tablet_consumption' => 'boolean',
        'multiple_pregnancy' => 'boolean',
    ];

    public function mother()
    {
        return $this->belongsTo(Mother::class);
    }

    public function children()
    {
        return $this->hasMany(Child::class);
    }
}
