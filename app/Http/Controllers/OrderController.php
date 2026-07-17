<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tiket;
use App\Models\DetailOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['event', 'detailOrders.tiket'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tiket_id' => 'required|exists:tikets,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            $tiket = Tiket::findOrFail($request->tiket_id);

            if ($request->jumlah > $tiket->stok) {
                return back()->with('error', 'Stok tiket tidak mencukupi.');
            }

            $subtotal = $tiket->harga * $request->jumlah;

            $order = Order::create([
                'user_id' => auth()->id(),
                'event_id' => $request->event_id,
                'order_date' => now(),
                'total_harga' => $subtotal,
            ]);

            DetailOrder::create([
                'order_id' => $order->id,
                'tiket_id' => $tiket->id,
                'jumlah' => $request->jumlah,
                'subtotal_harga' => $subtotal,
            ]);

            $tiket->decrement('stok', $request->jumlah);

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Pembelian tiket berhasil.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}