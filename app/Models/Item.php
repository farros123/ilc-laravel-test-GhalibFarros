<?php

namespace App\Models;

use App\Traits\LoggableActivity;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use LoggableActivity;
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    protected $fillable = [
        'category_id',
        'name',
        'price',
        'stock'
    ];
}
