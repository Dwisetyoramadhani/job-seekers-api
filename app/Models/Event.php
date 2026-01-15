<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function session()
    {
        return $this->hasMany(Session::class);
    }
    public function organizer()
    {
        return $this->hasMany(User::class, 'id');
    }
}
