<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    protected $fillable = ['name', 'hope', 'slogan', 'picture', 'personality_type_id'];
    // A commment belongs to a personality_type
    public function personality()
    {
        return $this->belongsTo(PersonalityType::class, 'personality_type_id');
    }
}
