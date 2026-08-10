<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildMonitoringNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'user_id',
        'monitoring_date',
        'notes',
        'intervention',
        'follow_up_status',
    ];

    protected $casts = [
        'monitoring_date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
