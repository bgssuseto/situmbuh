<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StuntingPrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'model_id',
        'requested_by',
        'measurement_id',
        'prediction_date',
        'predicted_height',
        'predicted_probability',
        'risk_level',
        'recommendation',
        'input_snapshot',
    ];

    protected $casts = [
        'prediction_date' => 'datetime',
        'input_snapshot' => 'array',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function model()
    {
        return $this->belongsTo(PredictionModel::class, 'model_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function measurement()
    {
        return $this->belongsTo(GrowthMeasurement::class, 'measurement_id');
    }
}
