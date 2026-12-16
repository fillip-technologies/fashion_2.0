<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image',
    ];

    public function getImageAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        if (is_string($value)) {
            // Handle double-json-encoded values like ""images/123.jpg"" or JSON arrays
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                if (is_array($decoded)) {
                    return $decoded[0] ?? null;
                }
                if (is_string($decoded)) {
                    return $decoded;
                }
            }
            return $value;
        }

        return $value;
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
