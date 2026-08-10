<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrowthMeasurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'recorded_by',
        'measurement_date',
        'age_month',
        'weight_kg',
        'height_cm',
        'head_circumference_cm',
        'bmi',
        'measurement_source',
        'notes',
    ];

    protected $casts = [
        'measurement_date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
