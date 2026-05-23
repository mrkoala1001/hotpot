<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class CustomerTicket extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id', 'customer_name', 'customer_id', 'subject', 
        'description', 'status', 'priority', 'assigned_to'
    ];
}
