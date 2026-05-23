<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class Odp extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id', 'name', 'latitude', 'longitude', 
        'port_total', 'port_used', 'address', 'status'
    ];
}
