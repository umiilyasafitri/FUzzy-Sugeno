<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuleCondition extends Model
{
    use HasFactory;

    protected $fillable = ['rule_id', 'symptom_id', 'membership_type'];

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }

    public function symptom()
    {
        return $this->belongsTo(Symptom::class);
    }
}
