<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = ['password'];


    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function videoRequests()
    {
        return $this->hasMany(VideoRequest::class, 'user_id', 'user_id');
    }

    public function videoPermissions()
    {
        return $this->hasMany(VideoPermission::class, 'user_id', 'user_id');
    }

    public function getAuthIdentifierName()
    {
        return 'user_id';
    }

}