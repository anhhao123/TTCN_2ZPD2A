<?php

namespace App\Http\Controllers;

use App\Models\ActivityPoint;
use Illuminate\Http\Request;

class ActivityPointController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Nếu là Admin/Manager xem tất cả, sinh viên chỉ xem điểm của chính mình
        if ($user->role === 'Admin' || $user->role === 'ClubBoard') {
            $points = ActivityPoint::with('user', 'event')->get();
        } else {
            $points = ActivityPoint::with('event')->where('user_id', $user->id)->get();
        }

        return response()->json($points);
    }
}