<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:20',
            'buyer_email' => 'required|email|max:255',
            'buyer_address' => 'required|string',
            'payment_method' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'shipping' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|string|exists:books,slug',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Generate unique invoice ID
            do {
                $invoiceId = 'ALY-' . rand(100000, 999999);
            } while (Order::where('invoice_id', $invoiceId)->exists());

            // Create Order
            $order = Order::create([
                'user_id' => auth()->id(),
                'invoice_id' => $invoiceId,
                'buyer_name' => $request->buyer_name,
                'buyer_phone' => $request->buyer_phone,
                'buyer_email' => $request->buyer_email,
                'buyer_address' => $request->buyer_address,
                'payment_method' => $request->payment_method,
                'subtotal' => $request->subtotal,
                'discount' => $request->discount,
                'shipping' => $request->shipping,
                'grand_total' => $request->grand_total,
                'status' => 'processing',
            ]);

            // Save Order Items and Decrement stock
            foreach ($request->items as $item) {
                $book = Book::where('slug', $item['id'])->firstOrFail();

                if ($book->stock < $item['qty']) {
                    throw new \Exception("Stok tidak mencukupi untuk buku: '{$book->title}'. Tersisa {$book->stock} pcs.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                ]);

                // Reduce stock
                $book->decrement('stock', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'invoice_id' => $order->invoice_id,
                'buyer_name' => $order->buyer_name,
                'buyer_address' => $order->buyer_address,
                'payment_method' => $order->payment_method,
                'grand_total' => $order->grand_total,
                'total_qty' => array_sum(array_column($request->items, 'qty')),
                'download_url' => route('orders.invoice.download', $order->invoice_id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function downloadInvoice($invoice_id)
    {
        $order = Order::with(['items.book', 'user'])->where('invoice_id', $invoice_id)->firstOrFail();

        $pdf = Pdf::loadView('invoice.pdf', compact('order'));
        return $pdf->download("invoice-{$order->invoice_id}.pdf");
    }
}
