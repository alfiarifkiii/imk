<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'items'          => 'required|array|min:1',
                'items.*.id'     => 'required|exists:menu_items,id',
                'items.*.qty'    => 'required|integer|min:1',
                'payment_method' => 'required|in:cash,debit',
                'paid_amount'    => 'required|integer|min:0',
                'order_type'     => 'required|string',
            ]);

            DB::transaction(function () use ($request) {
                $total = 0;
                $lines = [];

                foreach ($request->items as $item) {
                    $menu     = MenuItem::findOrFail($item['id']);
                    $subtotal = $menu->price * $item['qty'];
                    $total   += $subtotal;

                    $lines[] = [
                        'menu_item_id' => $menu->id,
                        'name'         => $menu->name,
                        'price'        => $menu->price,
                        'quantity'     => $item['qty'],
                        'subtotal'     => $subtotal,
                    ];
                }

                $transaction = Transaction::create([
                    'invoice_number' => 'INV-' . date('YmdHis') . '-' . Auth::id(),
                    'user_id'        => Auth::id(),
                    'total'          => $total,
                    'paid_amount'    => $request->paid_amount,
                    'change_amount'  => max(0, $request->paid_amount - $total),
                    'payment_method' => $request->payment_method,
                    'order_type'     => $request->order_type,
                ]);

                $transaction->items()->createMany($lines);
            });

            return response()->json(['success' => true]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'error' => 'Validasi gagal', 'detail' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Transaksi error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function laporan()
    {
        $transactions    = Transaction::with(['items', 'user'])->latest()->paginate(20);
        $totalPendapatan = Transaction::whereDate('created_at', today())->sum('total');
        $totalTransaksi  = Transaction::whereDate('created_at', today())->count();

        return view('kasir.laporan', compact('transactions', 'totalPendapatan', 'totalTransaksi'));
    }
}