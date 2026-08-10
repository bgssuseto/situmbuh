<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $table = 'children';

    protected $fillable = [
        'mother_id',
        'pregnancy_id',
        'nik',
        'name',
        'gender',
        'birth_date',
        'birth_place',
        'bblr_status',
    ];

    protected $casts = [
        'bblr_status' => 'boolean',
        'birth_date' => 'date',
    ];

    public function mother()
    {
        return $this->belongsTo(Mother::class);
    }

    public function pregnancy()
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function birthRecord()
    {
        return $this->hasOne(BirthRecord::class);
    }

    public function growthMeasurements()
    {
        return $this->hasMany(GrowthMeasurement::class)->orderBy('age_month', 'asc');
    }

    public function stuntingPredictions()
    {
        return $this->hasMany(StuntingPrediction::class)->latest('prediction_date');
    }

    public function latestPrediction()
    {
        return $this->hasOne(StuntingPrediction::class)->latestOfMany('prediction_date');
    }

    public function monitoringNotes()
    {
        return $this->hasMany(ChildMonitoringNote::class)->latest('monitoring_date');
    }
}
