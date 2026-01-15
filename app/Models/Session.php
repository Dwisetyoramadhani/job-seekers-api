<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = "event_sessions";
    protected $guarded = [];
    public function tickets(){
        return $this->belongsTo(Ticket::class,'event_session_id', 'id');
    }
    public function registration(){
        return $this->belongsTo(EventRegistration::class);
    }
}
