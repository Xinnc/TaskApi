<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Stock::query();

        $today = now()->format('Y-m-d');
        $query->whereDate('stock_date', $today);

        if ($request->filled('dateFrom')) {
            $query->whereDate('stock_date', '>=', $request->dateFrom);
        }

        $perPage = min($request->input('limit', 500), 500);

        return $query->paginate($perPage);
    }
}
