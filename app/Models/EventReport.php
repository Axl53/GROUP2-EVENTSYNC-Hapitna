<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventReport extends Model
{
    use HasFactory;

    protected $table = 'event_reports';

    protected $fillable = ['event_id','actual_attendees','remarks'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
