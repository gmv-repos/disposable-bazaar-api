<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sell_details extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_variant_id',
        'brand_id',
        'selected_attributes',
        'sell_id',
        'unit_product_cost',
        'unit_sell_price',
        'unit_vat',
        'sale_quantity',
        'total_discount',
        'total_payable_amount',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    protected $casts = [
        'selected_attributes' => 'array',
    ];

    public function productInfo()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    public function sellInfo()
    {
        return $this->belongsTo(Sell::class, 'sell_id', 'id');
    }

    public function sellProduct()
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id', 'id');
    }
}
