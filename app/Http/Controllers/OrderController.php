<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Session;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $user = auth()->user();
            $orders = Order::where('user_id', $user->id)->with([
                'user:id,name,email',
                'event:id,title',
                'items.ticket.session'
            ])->paginate(10);

            return OrderResource::collection($orders);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */


    protected function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));

        return "{$prefix}-{$date}-{$random}";
    }
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validate = $request->validate([
                'event_id' => 'required',
                'items' => 'required|array|min:1',
                'items.*.ticket_id' => 'required',
                'items.*.quantity' => 'required|integer|min:1|max:10'
            ], [
                'items.*.quantity.max' => 'Maximum quantity is 10 per ticket'
            ]);

            $totalAmount = 0;


            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => auth()->id(),
                'event_id' => $validate['event_id'],
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            foreach ($validate['items'] as $item) {
                $ticket = Ticket::findOrFail($item['ticket_id']);

                $subTotal = $ticket->price * $item['quantity'];
                $totalAmount += $subTotal;

                $stock = $ticket->quota - $ticket->sold;
                if ($stock < $item['quantity']) {
                    return response()->json([
                        'succsess' => 'false',
                        'message' => 'Failed to create order: Ticket ' . $ticket->name . ' is not available. Stock: ' . $stock
                    ], 422);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_id' => $ticket->id,
                    'quantity' => $item['quantity'],
                    'price' => $ticket->price,
                    'sub_total' => $subTotal,
                ]);
            }

            $order->update([
                'total_amount' => $totalAmount
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully. Please proceed with payment.',
                'data' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'total_amount' => $order->total_amount,
                    'total_amount_formatted' => rupiah($order->total_amount),
                    'status' => $order->status,
                    'status_label' => $order->statusLabel(),
                ]
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order, $id)
    {
        try {
            $order = Order::find($id);
            if ($order->status == 'paid') {
                return response()->json([
                    'success' => 'false',
                    'message' => 'Order cannot be cancelled. Current status: paid'
                ]);
            }

            $order->update([
                'status'=>'cancelled'
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully',
                'data' => [
                    'id' => $order->id,
                    'status' => $order->status,
                    'status_label' => $order->statusLabel(),
                ]
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}
