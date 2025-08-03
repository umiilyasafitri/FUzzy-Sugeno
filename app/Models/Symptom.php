<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Symptom extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'min_range', 'max_range'];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function ruleConditions()
    {
        return $this->hasMany(RuleCondition::class);
    }
}
