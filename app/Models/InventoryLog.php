<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    public const TYPE_INCREASE = 'increase';
    public const TYPE_DECREASE = 'decrease';

    public const REASON_IN_PERSON_SALE = 'in_person_sale';
    public const REASON_MANUAL_ADJUST = 'manual_adjust';

    protected $fillable = [
        'product_id',
        'sub_product_id',
        'order_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'reason',
        'note',
        'user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function subProduct()
    {
        return $this->belongsTo(SubProduct::class)->withTrashed();
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_INCREASE ? 'افزایش' : 'کاهش';
    }

    public function typeColor(): string
    {
        return $this->type === self::TYPE_INCREASE ? 'success' : 'danger';
    }

    public function reasonLabel(): string
    {
        return match ($this->reason) {
            self::REASON_IN_PERSON_SALE => 'فروش حضوری',
            self::REASON_MANUAL_ADJUST => 'اصلاح دستی',
            default => $this->reason,
        };
    }
}
