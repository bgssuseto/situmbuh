<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mother extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'puskesmas_id',
        'nik',
        'name',
        'birth_date',
        'age_at_registration',
        'education_id',
        'occupation_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class);
    }

    public function education()
    {
        return $this->belongsTo(MotherEducation::class, 'education_id');
    }

    public function occupation()
    {
        return $this->belongsTo(Occupation::class, 'occupation_id');
    }

    public function pregnancies()
    {
        return $this->hasMany(Pregnancy::class);
    }

    public function children()
    {
        return $this->hasMany(Child::class);
    }
}
