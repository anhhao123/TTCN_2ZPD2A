<?php

namespace App\Http\Controllers;

use App\Models\ClubMember;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Event::with(['club', 'registrations.user']);

        if ($user && $user->role === 'ClubBoard') {
            $myClubIds = ClubMember::where('user_id', $user->id)
                ->where('role_in_club', 'president')
                ->pluck('club_id');
            $query->whereIn('club_id', $myClubIds);
      } elseif ($user && $user->role === 'Student') {
        $query->where('approval_status', 'đã duyệt')
        ->where('end_time', '>=', now())
        ->whereDoesntHave('registrations', function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->whereNotNull('checked_in_at');
        });
}

        $events = $query->orderBy('start_time', 'asc')->get()->map(function ($event) use ($user) {
            if ($user) {
                $reg = EventRegistration::where('event_id', $event->id)
                    ->where('user_id', $user->id)
                    ->first();
                $event->registered = (bool) $reg;
                $event->registration_status = $reg?->status;
            } else {
                $event->registered = false;
                $event->registration_status = null;
            }
            return $event;
        });

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'estimated_budget' => 'nullable|numeric|min:0',
            'criteria_category' => 'nullable|string',
            'points' => 'required|integer|min:0',
        ]);

        if ($user->role === 'Manager') {
            $validated['approval_status'] = 'đã duyệt';
            $validated['approved_by'] = $user->id;
        } else {
            $validated['approval_status'] = 'chờ duyệt';
            $validated['approved_by'] = null;
        }

        $event = Event::create($validated);

        return response()->json([
            'message' => $user->role === 'Manager'
                ? 'Tạo và duyệt sự kiện thành công.'
                : 'Đã gửi sự kiện, chờ CTSV duyệt.',
            'data' => $event,
        ], 201);
    }

    public function approveEvent(Request $request, $id)
    {
        if ($request->user()->role !== 'Manager') {
            return response()->json(['message' => 'Chỉ CTSV mới có quyền duyệt sự kiện.'], 403);
        }

        $status = $request->input('approval_status', 'đã duyệt');
        $event = Event::findOrFail($id);
        $event->update([
            'approval_status' => $status,
            'approved_by' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Đã cập nhật trạng thái sự kiện.', 'data' => $event]);
    }

    public function destroy(Request $request, $id)
    {
        Event::findOrFail($id)->delete();
        return response()->json(['message' => 'Đã xóa sự kiện.']);
    }

    public function register(Request $request, $id)
    {
        $user = $request->user();
        $event = Event::findOrFail($id);

        $exists = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Bạn đã đăng ký sự kiện này rồi.'], 422);
        }

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'chờ duyệt',
        ]);

        return response()->json([
            'message' => 'Đã gửi đăng ký sự kiện, chờ Ban chủ nhiệm CLB duyệt.',
            'data' => $registration,
        ], 201);
    }

    public function approveRegistration(Request $request, $eventId, $registrationId)
    {
        $user = $request->user();
        $event = Event::findOrFail($eventId);

        if ($user->role === 'ClubBoard') {
            $isPresident = ClubMember::where('club_id', $event->club_id)
                ->where('user_id', $user->id)
                ->where('role_in_club', 'president')
                ->exists();
            if (!$isPresident) {
                return response()->json(['message' => 'Bạn không có quyền duyệt sự kiện này.'], 403);
            }
        } elseif ($user->role !== 'Manager') {
            return response()->json(['message' => 'Không có quyền thực hiện.'], 403);
        }

        $status = $request->input('status', 'đã duyệt');
        $registration = EventRegistration::where('event_id', $eventId)->findOrFail($registrationId);
        $registration->update(['status' => $status]);

        return response()->json([
            'message' => 'Đã cập nhật trạng thái đăng ký sự kiện.',
            'data' => $registration,
        ]);
    }
    public function generateCheckinCode(Request $request, $id)
    {
        $user = $request->user();
        $event = Event::findOrFail($id);

        if ($user->role === 'ClubBoard') {
            $isPresident = ClubMember::where('club_id', $event->club_id)
                ->where('user_id', $user->id)
                ->where('role_in_club', 'president')
                ->exists();
            if (!$isPresident) {
                return response()->json(['message' => 'Bạn không có quyền tạo mã cho sự kiện này.'], 403);
            }
        } elseif ($user->role !== 'Manager') {
            return response()->json(['message' => 'Không có quyền thực hiện.'], 403);
        }

        $minutes = (int) $request->input('minutes', 15);
        $code = strtoupper(\Illuminate\Support\Str::random(6));

        $event->update([
            'checkin_code' => $code,
            'checkin_expires_at' => now()->addMinutes($minutes),
        ]);

        return response()->json([
            'message' => 'Đã tạo mã điểm danh.',
            'checkin_code' => $code,
            'checkin_expires_at' => $event->checkin_expires_at,
        ]);
    }

    public function checkIn(Request $request, $id)
    {
        $user = $request->user();
        $request->validate([
            'checkin_code' => 'required|string',
        ]);

        $event = Event::findOrFail($id);

        if (!$event->checkin_code || !$event->checkin_expires_at) {
            return response()->json(['message' => 'Sự kiện chưa mở điểm danh.'], 422);
        }

        if (now()->gt($event->checkin_expires_at)) {
            return response()->json(['message' => 'Mã điểm danh đã hết hạn.'], 422);
        }

        if (strtoupper(trim($request->checkin_code)) !== strtoupper($event->checkin_code)) {
            return response()->json(['message' => 'Mã điểm danh không chính xác.'], 422);
        }

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$registration) {
            return response()->json(['message' => 'Bạn chưa đăng ký sự kiện này.'], 422);
        }

        if ($registration->status !== 'đã duyệt') {
            return response()->json(['message' => 'Đăng ký của bạn chưa được Ban chủ nhiệm duyệt.'], 422);
        }

        if ($registration->checked_in_at) {
            return response()->json(['message' => 'Bạn đã điểm danh sự kiện này rồi.'], 422);
        }

        $registration->update([
            'attendance_status' => 'đã điểm danh hợp lệ',
            'checked_in_at' => now(),
        ]);

        $semester = now()->month >= 9 ? 'HK1_' . now()->year : (now()->month >= 2 ? 'HK2_' . (now()->year - 1) : 'HK1_' . (now()->year - 1));

\App\Models\ActivityPoint::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'semester' => $semester,
            'points_earned' => $event->points,
        ]);

        return response()->json([
            'message' => 'Điểm danh thành công! Đã tự động cộng ' . $event->points . ' ĐRL.',
            'data' => $registration,
        ]);
    }
}