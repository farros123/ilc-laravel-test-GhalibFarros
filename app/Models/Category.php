<?php

namespace App\Models;

use App\Traits\LoggableActivity;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use LoggableActivity;
    public function items()
    {
        return $this->hasMany(Item::class);
    }
    protected $fillable = [
        'name'
    ];
}
