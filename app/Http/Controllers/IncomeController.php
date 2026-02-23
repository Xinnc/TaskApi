<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Income::query();

        if($request->filled('dateFrom')){
            $query->whereDate('received_at', '>=', $request->dateFrom);
        }
        if($request->filled('dateTo')){
            $query->whereDate('received_at', '<=', $request->dateTo);
        }
        $perPage = min($request->input('limit', 500), 500);

        $incomes = $query->paginate($perPage);

        return response()->json($incomes);
    }
}
