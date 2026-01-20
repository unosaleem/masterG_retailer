<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, HasApiTokens, SoftDeletes;

    protected $fillable = [
        'name','email','mobile','password', 'last_login_at',
        'is_online',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts (VERY IMPORTANT)
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_online'         => 'boolean',
    ];


}
