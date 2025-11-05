<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ic',
        'gender',
        'kohort',
        'class',
        'merit_points',
    ];

    public function contributionRecords()
    {
        return $this->hasMany(\App\Models\ContributionRecord::class, 'student_id')
                    ->with(['contribution', 'assignedBy']);
    }

    public function offenseRecords()
    {
        return $this->hasMany(\App\Models\OffenseRecord::class, 'student_id')
                    ->with(['offense', 'assignedBy']);
    }
}
