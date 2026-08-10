<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'birth_weight_gram',
        'birth_length_cm',
        'birth_head_circumference_cm',
        'gestational_age_weeks',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
