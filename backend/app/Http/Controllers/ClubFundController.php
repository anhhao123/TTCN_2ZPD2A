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
    $description = $request->input('description') ?? $request->input('title');
    $rawType = $request->input('transaction_type') ?? $request->input('type');

    $typeMap = [
        'Income' => 'thu',
        'income' => 'thu',
        'thu' => 'thu',
        'Thu' => 'thu',
        'Thu quỹ' => 'thu',
        'Expense' => 'chi',
        'expense' => 'chi',
        'chi' => 'chi',
        'Chi' => 'chi',
        'Chi quỹ' => 'chi',
    ];
    $transactionType = $typeMap[$rawType] ?? $rawType;

    $request->merge([
        'description' => $description,
        'transaction_type' => $transactionType,
    ]);

    $request->validate([
        'description' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'transaction_type' => 'required|in:thu,chi',
    ]);

    $fund = ClubFund::create([
        'club_id' => $clubId,
        'description' => $request->description,
        'amount' => $request->amount,
        'transaction_type' => $request->transaction_type,
        'created_by' => $request->user()->id,
    ]);

    return response()->json([
        'message' => 'Thêm giao dịch quỹ thành công',
        'fund' => $fund,
    ], 201);
}
}