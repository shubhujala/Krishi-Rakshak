<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Management extends Model
{
    protected $fillable = [
        'pest_id',
        'method_type',
        'recommendation_en', 'recommendation_hi', 'recommendation_pa',
        'dosage',
        'precautions_en', 'precautions_hi', 'precautions_pa',
    ];

    public function pest()
    {
        return $this->belongsTo(Pest::class);
    }
}
