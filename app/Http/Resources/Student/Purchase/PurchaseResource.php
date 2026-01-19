<?php

namespace App\Http\Resources\Student\Purchase;

use App\Models\Purchase;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    public function toArray($request)
    {
        $types = array_flip(Purchase::ENTITIES_FOR_PURCHASE);

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'entity_id' => $this->purchasable_id,
            'type' => $types[$this->purchasable_type] ?? null,
            'payment_method' => $this->payment_method,
            'cost' => $this->cost,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
