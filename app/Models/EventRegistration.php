<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    protected $table = "event_registrations";
    protected $guarded = [];

    public function session()
    {
        return $this->belongsTo(Session::class, 'event_session_id');
    }
}
