<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class Poster extends Model
{
    use BelongsToTenant;

    protected $fillable = ['user_id', 'title', 'image_url', 'is_active', 'type', 'description'];
}
