<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = [
        'name',
        'description',
        'deration',
        'price',
        'course_limit',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
