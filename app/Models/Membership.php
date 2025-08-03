<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = ['symptom_id', 'type', 'min_val', 'max_val'];

    public function symptom()
    {
        return $this->belongsTo(Symptom::class);
    }
}
