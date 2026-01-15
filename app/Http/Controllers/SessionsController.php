<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Ticket;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    public function createSession(Request $request, $id)
    {
        try {
            $validate = $request->validate([
                'event_id' => 'required|exists:events,id',
                'title' => 'required',
                'description' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                'capacity' => 'required'
            ]);

            $sessions = Session::create($validate);
            return response()->json([
                'success' => true,
                'data' => $sessions
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function updateSession(Request $request, $id)
    {
        try {
            $validate = $request->validate([
                'title' => 'required',
                'description' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                'capacity' => 'required'
            ]);

            $sessions = Session::where('event_id', $id)->first();
            $sessions->update([
                'title' => $validate['title'],
                'description' => $validate['description'],
                'start_time' => $validate['start_time'],
                'end_time' => $validate['end_time'],
                'capacity' => $validate['capacity']
            ]);

            return response()->json([
                'success' => true,
                'data' => $sessions
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
    public function deleteSession(Request $request, $id)
    {
        try {
            $sessions = Session::findOrFail( $id)->first();
            $sessions->delete();

            return response()->json([
                'success' => true,
                'message' => 'success'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    public function createTicket(Request $request, $id)
    {
        try {
            $validate = $request->validate([
                'event_session_id' => 'required|exists:event_sessions,id',
                'name' => 'required',
                'description' => 'required',
                'price' => 'required',
                'quota' => 'required',
            ]);
            $sessions = Ticket::create($validate);

            return response()->json([
                'success' => true,
                'message' => 'success',
                'data'=>$sessions
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}
