<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class InventoryCategory extends Model
{
    use BelongsToTenant;

    protected $fillable = ['user_id', 'name', 'description'];

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'category_id');
    }
}
