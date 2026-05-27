<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'name_en', 'name_hi', 'name_pa',
        'description_en', 'description_hi', 'description_pa',
        'image',
    ];

    public function pests()
    {
        return $this->hasMany(Pest::class);
    }

    public function queries()
    {
        return $this->hasMany(Query::class);
    }
}
