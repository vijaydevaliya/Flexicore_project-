<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationSetting extends Model
{
    use HasFactory;

    protected $table = 'location_settings';

    protected $fillable = [
        'address',
        'latitude',
        'longitude',
    ];
}
