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
public function exportCsv(Request $request)
    {
        $user = $request->user();
        $query = \App\Models\ActivityPoint::with(['user', 'event']);

        if ($user->role === 'ClubBoard') {
            $myClubIds = \App\Models\ClubMember::where('user_id', $user->id)
                ->where('role_in_club', 'president')
                ->pluck('club_id');
            $query->whereHas('event', function ($q) use ($myClubIds) {
                $q->whereIn('club_id', $myClubIds);
            });
        } elseif ($user->role !== 'Manager') {
            return response()->json(['message' => 'Bạn không có quyền xuất danh sách ĐRL.'], 403);
        }

        $points = $query->orderBy('semester', 'desc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="danh_sach_diem_ren_luyen.csv"',
        ];

        $callback = function () use ($points) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['MSSV', 'Ho va ten', 'Su kien', 'Hoc ky', 'Tieu chi', 'Diem RL']);

            foreach ($points as $p) {
                fputcsv($file, [
                    $p->user?->username ?? '',
                    $p->user?->full_name ?? '',
                    $p->event?->event_name ?? '',
                    $p->semester ?? '',
                    $p->criteria_category ?? '',
                    $p->points ?? 0,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}