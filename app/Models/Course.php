<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'title', 'instructor', 'credits'];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
