<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Members extends Model
{
    protected $table = 'members';

    protected $fillable = [
        'name',
        'age',
        'contact_number',
        'membership_type',
    ];

    public function sessions()
    {
        return $this->hasMany(Sessions::class, 'member_id');
    }
}
