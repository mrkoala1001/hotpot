<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class Inventory extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'merk', 
        'mac_address', 'serial_number', 'status', 'condition'
    ];

    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'category_id');
    }
}
