<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageLimitation extends Model
{
    protected $fillable = [
        'package_id',
        'quantity',
        'time_period',
        'limit_type',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
