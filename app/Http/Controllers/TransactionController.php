<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function receipt($id)
    {
        $transaction = Transaction::with('details.product', 'user')->findOrFail($id);
        return view('transactions.receipt', compact('transaction'));
    }

    public function pos()
    {
        return view('pos.index');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }

    
    public function apiIndex()
    {
        return response()->json(Transaction::with('details.product')->latest()->get());
    }

    public function storeApi(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'total_price' => 'required|numeric',
            'cash_received' => 'nullable|numeric',
            'change_amount' => 'nullable|numeric'
        ]);

        $orderId = 'TRX-' . Str::uuid()->toString();

        
        \DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'order_id' => $orderId,
                'user_id' => auth()->id() ?? 1,
                'total_price' => $request->total_price,
                'payment_method' => $request->payment_method,
                'status' => $request->payment_method == 'cash' ? 'success' : 'pending',
                'cash_received' => $request->cash_received,
                'change_amount' => $request->change_amount,
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                $subtotal = $product->price * $item['qty'];
                
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'subtotal' => $subtotal,
                ]);

                
                $product->decrement('stock', $item['qty']);
            }

            \DB::commit();

            
            if ($request->payment_method != 'cash') {
                \Midtrans\Config::$serverKey = config('midtrans.server_key');
                \Midtrans\Config::$isProduction = config('midtrans.is_production');
                \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
                \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

                $params = array(
                    'transaction_details' => array(
                        'order_id' => $orderId,
                        'gross_amount' => $request->total_price,
                    ),
                    'customer_details' => array(
                        'first_name' => 'Cashier',
                        'last_name' => 'Gressoy',
                        'email' => 'admin@gressoy.com',
                    ),
                );

                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $transaction->update(['snap_token' => $snapToken]);
                
                return response()->json([
                    'success' => true,
                    'transaction' => $transaction,
                    'snap_token' => $snapToken
                ]);
            }

            return response()->json([
                'success' => true,
                'transaction' => $transaction
            ]);

        } catch (\Exception $e) {
            \DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        
        $orderId = $request->order_id ?? '';
        $statusCode = $request->status_code ?? '';
        $grossAmount = $request->gross_amount ?? '';
        
        $hashed = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);
        
        if ($hashed == $request->signature_key) {
            $transaction = Transaction::where('order_id', $request->order_id)->first();
            
            if ($transaction) {
                if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                    $transaction->update(['status' => 'success']);
                } elseif ($request->transaction_status == 'cancel' || $request->transaction_status == 'deny' || $request->transaction_status == 'expire') {
                    $transaction->update(['status' => 'failed']);
                }
            }
        }
        
        return response()->json(['message' => 'Processed']);
    }
}
