<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainers extends Model
{
    protected $table = 'trainers';

    protected $fillable = [
        'name',
        'specialization',
        'experience_years',
    ];

    public function sessions()
    {
        return $this->hasMany(Sessions::class, 'trainer_id');
    }
}
