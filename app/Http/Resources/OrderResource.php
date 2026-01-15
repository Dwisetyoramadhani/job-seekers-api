<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,

            'user' => new UserResource($this->whenLoaded('user')),
            'event' => new EventMiniResource($this->whenLoaded('event')),

            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            ),

            'total_amount' => $this->total_amount,
            'total_amount_formatted' => rupiah($this->total_amount),

            'status' => $this->status,
            'status_label' => $this->statusLabel(),

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
