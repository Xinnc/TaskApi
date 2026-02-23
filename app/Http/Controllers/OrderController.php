<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if($request->filled('dateFrom')){
            $query->whereDate('order_date', '>=', $request->dateFrom);
        }
        if($request->filled('dateTo')){
            $query->whereDate('order_date', '<=', $request->dateTo);
        }
        $perPage = min($request->input('limit', 500), 500);

        $orders = $query->paginate($perPage);

        return response()->json($orders);
    }
}
