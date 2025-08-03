<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = ['output_value'];

    public function conditions()
    {
        return $this->hasMany(RuleCondition::class);
    }
}
