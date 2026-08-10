<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotherEducation extends Model
{
    use HasFactory;

    protected $table = 'mother_educations';

    protected $fillable = ['name'];

    public function mothers()
    {
        return $this->hasMany(Mother::class, 'education_id');
    }
}
