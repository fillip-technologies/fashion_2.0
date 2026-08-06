<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $fillable = [
        'category_id',
        'sub_category_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'sku',
        'stock',
        'thumbnail',
        'status',
        'returnable_days',
        'delivery',
        'material_breakdown',
        'product_story',
        'payment',
        'packaging',
        'size',
        'color',
        'ref.no',
        'the_line'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

   public function productImg(){
    return $this->hasMany(ProductImage::class);
   }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function relatedProducts()
    {
        return $this->belongsToMany(
            Product::class,
            'related_products',
            'product_id',
            'related_product_id'
        );
    }

    public function price()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function cart(){
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

 public function wishlist(){
    return $this->hasMany(WishList::class);
  }
}
