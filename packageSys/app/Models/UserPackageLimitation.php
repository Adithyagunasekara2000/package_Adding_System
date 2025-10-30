<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPackageLimitation extends Model
{
   protected $fillable = [
    'user_id',
    'package_id',
    'subcategory_id',
    'limit_type',
    'quantity',
    'time_period',
    'remaining_quantity',
    'used_quantity',
    'expires_at',
];
protected $casts = [
    'expires_at' => 'datetime',
];
protected $dates = ['expires_at'];

   

 public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}
public function package()
{
    return $this->belongsTo(Package::class, 'package_id');
}

public function subcategory()
{
    return $this->belongsTo(Subcategory::class);
}

public function packageLimitation()
{
    return $this->belongsTo(PackageLimitation::class);
}
public function subLimits()
{
    
    return $this->hasMany(UserPackageLimitation::class, 'package_id', 'package_id')
        ->where('user_id', $this->user_id)
        ->whereNotNull('subcategory_id');
}
public function extensions()
{
    return $this->hasMany(\App\Models\PackageExtension::class, 'package_id', 'package_id');
}



}
