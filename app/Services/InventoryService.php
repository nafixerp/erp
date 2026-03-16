<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemStock;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Update stock for an item at a specific location/color/size.
     *
     * @param int $itemId
     * @param float $quantity (positive to add, negative to deduct)
     * @param int|null $placeId
     * @param int|null $colorId
     * @param int|null $sizeId
     * @param float $rate (for value calculation)
     * @return ItemStock
     */
    public function updateStock(
        int $itemId,
        float $quantity,
        ?int $placeId = null,
        ?int $colorId = null,
        ?int $sizeId = null,
        float $rate = 0
    ): ItemStock {
        return DB::transaction(function () use ($itemId, $quantity, $placeId, $colorId, $sizeId, $rate) {
            $stock = ItemStock::firstOrCreate(
                [
                    'item_id' => $itemId,
                    'place_id' => $placeId,
                    'color_id' => $colorId,
                    'size_id' => $sizeId,
                ],
                ['quantity' => 0, 'value' => 0]
            );

            $stock->quantity += $quantity;
            $stock->value += ($quantity * $rate);

            if ($stock->quantity < 0) {
                $stock->quantity = 0;
            }
            if ($stock->value < 0) {
                $stock->value = 0;
            }

            $stock->save();

            return $stock;
        });
    }

    /**
     * Process stock changes for a sale (deduct stock).
     */
    public function processSaleStock($sale): void
    {
        foreach ($sale->items as $item) {
            $this->updateStock(
                $item->item_id,
                -($item->quantity + $item->free_qty),
                $item->place_id ?? $sale->place_id,
                $item->color_id,
                $item->size_id,
                $item->rate
            );
        }
    }

    /**
     * Process stock changes for a purchase (add stock).
     */
    public function processPurchaseStock($purchase): void
    {
        foreach ($purchase->items as $item) {
            $this->updateStock(
                $item->item_id,
                $item->quantity + $item->free_qty,
                $item->place_id ?? $purchase->place_id,
                $item->color_id,
                $item->size_id,
                $item->rate
            );
        }
    }

    /**
     * Process stock return (add back for sales return, deduct for purchase return).
     */
    public function processSalesReturnStock($return): void
    {
        foreach ($return->items as $item) {
            $this->updateStock(
                $item->item_id,
                $item->quantity,
                $item->place_id ?? $return->place_id,
                $item->color_id,
                $item->size_id,
                $item->rate
            );
        }
    }

    public function processPurchaseReturnStock($return): void
    {
        foreach ($return->items as $item) {
            $this->updateStock(
                $item->item_id,
                -$item->quantity,
                $item->place_id ?? $return->place_id,
                $item->color_id,
                $item->size_id,
                $item->rate
            );
        }
    }

    /**
     * Transfer stock between places.
     */
    public function transferStock($transfer): void
    {
        DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                // Deduct from source
                $this->updateStock(
                    $item->item_id,
                    -$item->quantity,
                    $transfer->from_place_id,
                    $item->color_id,
                    $item->size_id,
                    $item->rate
                );

                // Add to destination
                $this->updateStock(
                    $item->item_id,
                    $item->quantity,
                    $transfer->to_place_id,
                    $item->color_id,
                    $item->size_id,
                    $item->rate
                );
            }
        });
    }

    /**
     * Get stock summary for an item across all locations.
     */
    public function getStockSummary(int $itemId): array
    {
        return ItemStock::where('item_id', $itemId)
            ->with(['place', 'color', 'size'])
            ->get()
            ->toArray();
    }

    /**
     * Get items below reorder level.
     */
    public function getReorderItems(): \Illuminate\Database\Eloquent\Collection
    {
        return Item::where('active', true)
            ->where('reorder_level', '>', 0)
            ->get()
            ->filter(function ($item) {
                return $item->total_stock <= $item->reorder_level;
            });
    }

    /**
     * Get stock valuation report.
     */
    public function getStockValuation(?int $placeId = null): array
    {
        $query = ItemStock::with(['item', 'place', 'color', 'size'])
            ->where('quantity', '>', 0);

        if ($placeId) {
            $query->where('place_id', $placeId);
        }

        $stocks = $query->get();
        $totalValue = $stocks->sum('value');

        return [
            'stocks' => $stocks,
            'total_value' => $totalValue,
        ];
    }
}
