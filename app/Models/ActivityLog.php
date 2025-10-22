<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false; // we only set created_at manually in migration
    protected $fillable = ['admin_id','action','details','created_at'];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}