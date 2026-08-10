<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PredictionModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'algorithm',
        'version',
        'target',
        'features',
        'accuracy',
        'precision_score',
        'recall_score',
        'f1_score',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function predictions()
    {
        return $this->hasMany(StuntingPrediction::class, 'model_id');
    }
}
