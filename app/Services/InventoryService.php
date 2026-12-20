<?php

namespace App\Services;

use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\SubProduct;

class InventoryService
{
    public function change(
        Product $product,
        ?SubProduct $subProduct,
        string $type,
        int $quantity,
        string $reason,
        ?int $orderId = null,
        ?string $note = null
    ): InventoryLog {
        $quantity = abs($quantity);

        if ($subProduct) {
            $before = (int) ($subProduct->count ?? 0);
            $after = $type === InventoryLog::TYPE_INCREASE ? $before + $quantity : $before - $quantity;
            $subProduct->update(['count' => $after]);
        } else {
            $before = (int) ($product->count ?? 0);
            $after = $type === InventoryLog::TYPE_INCREASE ? $before + $quantity : $before - $quantity;
            $product->update(['count' => $after]);
        }

        return InventoryLog::create([
            'product_id' => $product->id,
            'sub_product_id' => $subProduct?->id,
            'order_id' => $orderId,
            'type' => $type,
            'quantity' => $quantity,
            'stock_before' => $before,
            'stock_after' => $after,
            'reason' => $reason,
            'note' => $note,
            'user_id' => auth()->id(),
        ]);
    }
}
