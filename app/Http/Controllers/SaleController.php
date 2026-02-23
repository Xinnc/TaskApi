<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query();

        if($request->filled('dateFrom')){
            $query->whereDate('sold_at', '>=', $request->dateFrom);
        }
        if($request->filled('dateTo')){
            $query->whereDate('sold_at', '<=', $request->dateTo);
        }
        $perPage = min($request->input('limit', 500), 500);

        $sales = $query->orderBy('sold_at', 'desc')->paginate($perPage);

        return response()->json($sales);
    }
}
