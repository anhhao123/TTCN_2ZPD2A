<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(Event::with('club')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'points' => 'required|integer|min:0',
        ]);

        $event = Event::create([
            'club_id' => $request->club_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'points' => $request->points,
            'status' => 'Pending',
            'approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Tạo sự kiện thành công, chờ duyệt',
            'event' => $event
        ], 201);
    }

    public function register(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Không tìm thấy sự kiện'], 404);
        }

        $userId = $request->user()->id;

        $exists = EventRegistration::where('event_id', $id)->where('user_id', $userId)->exists();

        if ($exists) {
            return response()->json(['message' => 'Bạn đã đăng ký tham gia sự kiện này rồi'], 400);
        }

        $registration = EventRegistration::create([
            'event_id' => $id,
            'user_id' => $userId,
            'status' => 'Registered',
        ]);

        return response()->json([
            'message' => 'Đăng ký tham gia sự kiện thành công',
            'registration' => $registration
        ], 201);
    }
}