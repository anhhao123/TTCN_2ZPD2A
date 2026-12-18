<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubMember;
use App\Models\User;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Club::with('members.user');

        if ($user && $user->role === 'ClubBoard') {
            $myClubIds = ClubMember::where('user_id', $user->id)
                ->where('role_in_club', 'president')
                ->pluck('club_id');
            $query->whereIn('id', $myClubIds);
        }

        $clubs = $query->get()->map(function ($club) use ($user) {
            if ($user) {
                $membership = ClubMember::where('club_id', $club->id)
                    ->where('user_id', $user->id)
                    ->first();
                $club->join_status = $membership?->join_status;
            } else {
                $club->join_status = null;
            }
            return $club;
        });

        return response()->json($clubs);
    }

    public function show($id)
    {
        $club = Club::with('members.user')->findOrFail($id);
        return response()->json($club);
    }

    public function join(Request $request, $id)
    {
        $user = $request->user();
        $club = Club::findOrFail($id);

        $exists = ClubMember::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Bạn đã gửi yêu cầu hoặc đã là thành viên CLB này.'], 422);
        }

        $member = ClubMember::create([
            'club_id' => $club->id,
            'user_id' => $user->id,
            'role_in_club' => 'member',
            'join_status' => 'chờ duyệt',
            'join_date' => now(),
        ]);

        return response()->json([
            'message' => 'Đã gửi yêu cầu gia nhập CLB, chờ Ban chủ nhiệm duyệt.',
            'data' => $member,
        ], 201);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'club_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'established_date' => 'nullable|date',
        ]);

        $validated['status'] = ($user->role === 'Manager') ? 'Active' : 'Inactive';

        $club = Club::create($validated);

        if ($user->role === 'ClubBoard') {
            ClubMember::create([
                'club_id' => $club->id,
                'user_id' => $user->id,
                'role_in_club' => 'president',
                'join_status' => 'đã duyệt',
                'join_date' => now(),
            ]);
        }

        return response()->json([
            'message' => $user->role === 'Manager'
                ? 'Tạo câu lạc bộ thành công.'
                : 'Đã gửi đề xuất tạo CLB mới, chờ CTSV duyệt.',
            'data' => $club,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $club = Club::findOrFail($id);
        $validated = $request->validate([
            'club_name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'established_date' => 'nullable|date',
            'status' => 'sometimes|string',
        ]);

        $club->update($validated);
        return response()->json(['message' => 'Cập nhật CLB thành công.', 'data' => $club]);
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'Manager') {
            return response()->json(['message' => 'Chỉ CTSV mới có quyền xóa CLB.'], 403);
        }
        Club::findOrFail($id)->delete();
        return response()->json(['message' => 'Đã xóa câu lạc bộ.']);
    }

    public function approveClub(Request $request, $id)
    {
        if ($request->user()->role !== 'Manager') {
            return response()->json(['message' => 'Chỉ CTSV mới có quyền duyệt CLB.'], 403);
        }
        $status = $request->input('status', 'Active');
        $club = Club::findOrFail($id);
        $club->update(['status' => $status]);
        return response()->json(['message' => 'Đã cập nhật trạng thái CLB.', 'data' => $club]);
    }

    public function addMember(Request $request, $clubId)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'role_in_club' => 'required|in:president,member',
        ]);

        $targetUser = User::where('username', $validated['username'])->first();
        if (!$targetUser) {
            return response()->json(['message' => 'Không tìm thấy MSSV này.'], 404);
        }

        $exists = ClubMember::where('club_id', $clubId)->where('user_id', $targetUser->id)->first();
        if ($exists) {
            return response()->json(['message' => 'Sinh viên này đã ở trong CLB.'], 422);
        }

        $member = ClubMember::create([
            'club_id' => $clubId,
            'user_id' => $targetUser->id,
            'role_in_club' => $validated['role_in_club'],
            'join_status' => 'đã duyệt',
            'join_date' => now(),
        ]);

        return response()->json(['message' => 'Đã thêm thành viên.', 'data' => $member], 201);
    }

    public function updateMember(Request $request, $clubId, $memberId)
    {
        $member = ClubMember::where('club_id', $clubId)->findOrFail($memberId);
        $member->update($request->only(['role_in_club', 'join_status']));
        return response()->json(['message' => 'Đã cập nhật thành viên.', 'data' => $member]);
    }

    public function removeMember($clubId, $memberId)
    {
        ClubMember::where('club_id', $clubId)->findOrFail($memberId)->delete();
        return response()->json(['message' => 'Đã xóa thành viên khỏi CLB.']);
    }
}