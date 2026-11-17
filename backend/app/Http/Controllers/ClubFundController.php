<?php

namespace App\Http\Controllers;

use App\Models\ClubFund;
use Illuminate\Http\Request;

class ClubFundController extends Controller
{
    public function index($clubId)
    {
        $funds = ClubFund::where('club_id', $clubId)->with('creator')->get();
        return response()->json($funds);
    }

    public function store(Request $request, $clubId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'type' => 'required|in:Income,Expense',
        ]);

        $fund = ClubFund::create([
            'club_id' => $clubId,
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
            'created_by' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Thêm giao dịch quỹ thành công',
            'fund' => $fund
        ], 201);
    }
}