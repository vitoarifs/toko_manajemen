<?php

namespace App\Models;

use App\Models\User;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockAdjustment;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'qty',
        'reference_id',
        'note'
    ];

    const TYPE_PURCHASE = 'purchase';
    const TYPE_SALE = 'sale';
    const TYPE_ADJUSTMENT = 'adjustment';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adjustment()
    {
        return $this->belongsTo(
            StockAdjustment::class,
            'reference_id'
        );
    }

    public function purchase()
    {
        return $this->belongsTo(
            Purchase::class,
            'reference_id'
        );
    }
}
