<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
   protected $fillable = [
    'package_id',
    'name',
    'price',
    'limit_type',      // <--- add this
    'quantity',        // <--- add this
    'time_period', 
    'time_unit',    // <--- add this
    'pdf_file',
    'video_url',
];


    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }


    public function userLimitations()
    {
        return $this->hasMany(UserPackageLimitation::class, 'subcategory_id');
    }

    public function limitations()
    {
        return $this->hasMany(SubcategoryLimitation::class);
    }
}

