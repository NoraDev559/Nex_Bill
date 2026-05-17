<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable 
{
    use HasFactory, Notifiable, HasRoles;
protected $fillable = [
    // الاعمده قابلة التعبئة 
    'name',
    'email',
    'password',
    'Status',     
    'roles_name',
];

    protected $hidden = [
        // الحقول المخفية
        'password', 
        'remember_token',
    ];

    protected $casts = [
       
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
     
       
    ];
}