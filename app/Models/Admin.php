<?php

namespace App\Models;

// ❗ IMPORTANT: Make sure this is imported
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// ❗ IMPORTANT: Change 'extends Model' to 'extends Authenticatable'
class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
