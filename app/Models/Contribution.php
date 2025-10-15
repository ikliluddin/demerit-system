<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    use HasFactory;

    protected $fillable = ['contribute_type', 'merit'];

    public function records()
    {
        return $this->hasMany(ContributionRecord::class);
    }
}