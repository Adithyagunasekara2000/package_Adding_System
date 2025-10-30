<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

   

public function purchasedPackages()
{
    return $this->hasManyThrough(
        \App\Models\Package::class,           
        \App\Models\UserPackageLimitation::class, 
        'user_id',                             
        'id',                                  
        'id',                                  
        'subcategory_id'                       
    );
}
public function userPackageLimitations()
{
    return $this->hasMany(\App\Models\UserPackageLimitation::class, 'user_id');
}
public function isAdmin():bool
{
    return $this->role === 'admin';
}


}
