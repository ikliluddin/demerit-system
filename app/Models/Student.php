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

    public function offenseRecords()
    {
        return $this->hasMany(OffenseRecord::class);
    }

    public function contributionRecords()
    {
        return $this->hasMany(ContributionRecord::class);
    }
}
