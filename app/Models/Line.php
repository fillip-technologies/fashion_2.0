<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    protected $fillable = [
        'title',
        'description',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'line_id');
    }
}
