<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Transaction::where('status', 'success')->sum('total_price');
        $totalTransactions = Transaction::count();
        $bestProduct = TransactionDetail::selectRaw('product_id, sum(quantity) as total_qty')
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->first();
            
        $topProduct = $bestProduct ? Product::find($bestProduct->product_id) : null;

        return view('dashboard', compact('totalRevenue', 'totalTransactions', 'topProduct'));
    }
}
