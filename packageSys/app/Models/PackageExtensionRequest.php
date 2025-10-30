<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageExtensionRequest extends Model
{
    protected $fillable = [
        'user_id',
        'user_package_limitation_id',
        'extend_type',
        'additional_quantity',
        'additional_time',
        'time_unit',
        'status',
    ];

  
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function userPackageLimitation()
    {
        return $this->belongsTo(UserPackageLimitation::class, 'user_package_limitation_id');
    }
}
