<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{

    protected $table = "tickets";
    protected $guarded = [];
    public function session()
    {
        return $this->hasMany(Session::class, 'event_session_id', 'id');
    }
}
