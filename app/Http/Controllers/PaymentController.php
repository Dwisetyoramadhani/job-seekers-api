<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function confirm(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $validate = $request->validate([
                'payment_method' => 'required'
            ]);

            $order = Order::find($id);
            $order->update([
                'status' => 'paid'
            ]);
            $items = OrderItem::where('order_id', $order->id)->first();
            $ticket = Ticket::find($items->ticket_id);

            $payload = [
                'ticket_id' => $ticket->id,
                'code' => Str::uuid()->toString()
            ];

            $user = auth()->user();

            $registration = EventRegistration::create([
                'user_id' => $user->id,
                'event_session_id' => $ticket->event_session_id,
                'order_item_id' => $items->id,
                'ticket_name' => $ticket->name,
                'ticket_price' => $ticket->price,
                'qr_code' => base64_encode(json_encode($payload))
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment confirmed successfully. Event registration has been created.',
                'data' => [
                    'order' => [
                        'id' => $order->id,
                        'status' => $order->status,
                        'status_label' => $order->statusLabel(),
                    ],
                    'regostration' => [
                        "id" => $registration->id,
                        "ticket_name" => $registration->ticket_name,
                        "qr_code" => $registration->qr_code,
                        "checked_in" => $registration->checked_in,
                        "registered_at" => $registration->created_at
                    ]
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => 'false',
                'message' => $th->getMessage()
            ]);
        }
    }
}
