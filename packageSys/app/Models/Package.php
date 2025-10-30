<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PackageLimitation;
class Package extends Model
{
     protected $fillable = [
        'name', 
        'price', 
        'description', 
        'limit_type', 
        'quantity', 
        'time_period', 
        'time_unit',
        'user_id'
    ];
    public function packageLimitations()
    {
        return $this->hasMany(PackageLimitation::class);
    }
    public function subcategories() {
        return $this->hasMany(Subcategory::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function limitations()
    {
        return $this->packageLimitations();
    }
     public function userPackageLimitations()
    {
        return $this->hasMany(UserPackageLimitation::class, 'package_id');
    }

}
