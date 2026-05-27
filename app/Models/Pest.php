<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pest extends Model
{
    protected $fillable = [
        'crop_id',
        'name_en', 'name_hi', 'name_pa',
        'scientific_name',
        'description_en', 'description_hi', 'description_pa',
        'symptoms_en', 'symptoms_hi', 'symptoms_pa',
        'image',
        'severity',
    ];

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }

    public function management()
    {
        return $this->hasMany(Management::class);
    }
}
