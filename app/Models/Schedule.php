<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['event_id','activity_name','start_time','end_time','facilitator'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}