<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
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

            'ticket' => new TicketResource(
                $this->whenLoaded('ticket')
            ),

            'quantity' => $this->quantity,
            'price' => $this->price,
            'price_formatted' => rupiah($this->price),

            'sub_total' => $this->price * $this->quantity,
            'sub_total_formatted' => rupiah($this->price * $this->quantity),
        ];
    }
}
