<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function myRegis()
    {
        try {
            $user = auth()->user();
            $registration = EventRegistration::where('user_id', $user->id)->first();
            $registration->load('session');
            return response()->json([
                'data' => $registration
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => 'false',
                'message' => $th->getMessage()
            ]);
        }
    }

    public function cekIn(Request $request, $id)
    {
        try {
            $validate = $request->validate([
                'qr_code' => 'required'
            ]);

            $tiket = EventRegistration::find($id);
            if ($tiket->qr_code !== $validate['qr_code']) {
                return response()->json([
                    'success'=> false,
                    'message' => 'Invalid QR Code'
                ]);
            }
            if ($tiket->checked_in == true) {
                return response()->json([
                    'success'=> false,
                    'message' => 'Ticket has already been checked in on' .' '. $tiket->checked_in_at
                ]);
            }

            $tiket->update([
                'checked_in' => true,
                'checked_in_at' => Carbon::now(),
            ]);

            return response()->json([
                'success'=> true,
                'message' => 'Check-in successful',
                'data' => [
                    'id' => $tiket->id,
                    'checked_in' => $tiket->checked_in,
                    'checked_in_at' => $tiket->checked_in_at,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}
