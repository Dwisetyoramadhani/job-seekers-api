<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Event::query();

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            }

            $events = $query->withCount([
                'session as total_sessions'
            ])
                ->with(['session'])
                ->paginate(10);
            return response()->json([
                'success' => 'true',
                'data' => $events
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'succes' => 'false',
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event, $id)
    {
        try {
            $data = Event::withCount([
                'session as total_sessions'
            ])->with('session', 'organizer')->find($id);
            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found',
                ]);
            }
            return response()->json([
                'success' => true,
                'message'=>'Event detail fetched successfully',
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'succes' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function myEvent()
    {
        try {
            $organizer = auth()->user();
            $query = Event::query();

            $events = $query
                ->where('organizer_id', $organizer->id)
                ->withCount('session')
                ->with('session')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $events
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'succes' => 'false',
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        //
    }
}
