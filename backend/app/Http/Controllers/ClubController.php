<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubMember;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index()
    {
        return response()->json(Club::with('members')->get());
    }

    public function show($id)
    {
        $club = Club::with(['members.user', 'funds', 'events'])->find($id);

        if (!$club) {
            return response()->json(['message' => 'Không tìm thấy câu lạc bộ'], 404);
        }

        return response()->json($club);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:clubs',
            'description' => 'nullable|string',
        ]);

        $club = Club::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Tạo câu lạc bộ thành công',
            'club' => $club
        ], 201);
    }

    public function join(Request $request, $id)
    {
        $club = Club::find($id);

        if (!$club) {
            return response()->json(['message' => 'Không tìm thấy câu lạc bộ'], 404);
        }

        $userId = $request->user()->id;

        $exists = ClubMember::where('club_id', $id)->where('user_id', $userId)->exists();

        if ($exists) {
            return response()->json(['message' => 'Bạn đã là thành viên hoặc đã gửi yêu cầu tham gia câu lạc bộ này'], 400);
        }

        $membership = ClubMember::create([
            'club_id' => $id,
            'user_id' => $userId,
            'role' => 'Member',
            'status' => 'Pending',
        ]);

        return response()->json([
            'message' => 'Đăng ký tham gia câu lạc bộ thành công, chờ ban chủ nhiệm duyệt',
            'membership' => $membership
        ], 201);
    }
}