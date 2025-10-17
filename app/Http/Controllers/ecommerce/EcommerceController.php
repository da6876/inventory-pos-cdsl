<?php

namespace App\Http\Controllers\ecommerce;

use App\Http\Controllers\Controller;
use App\Models\inventory\ecom\Order;
use App\Models\inventory\ecom\OrderItems;
use App\Models\inventory\pos\PosSale;
use App\Models\inventory\pos\PosSaleItem;
use App\Models\inventory\purchase\ProductInventory;
use App\Models\stock\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EcommerceController extends Controller
{
    public function index(){
        return view('ecom.home');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|string|in:cash,paid',
            'terminal_id' => 'nullable|exists:pos_terminals,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();

        DB::beginTransaction();

        try {
            $totalAmount = 0;

            $sale = Order::create([
                'user_id' => $user?->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'shipping_address' => $validated['address'],
                'payment_status' => $validated['payment_method'],
                'total_amount' => 0,
                'discount_amount' => 0,
                'status' => 'pending',
            ]);

            foreach ($validated['items'] as $item) {
                $lineTotal = $item['quantity'] * $item['price'];
                $totalAmount += $lineTotal;

                OrderItems::create([
                    'order_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                ]);

                $inventory = ProductInventory::where('product_id', $item['product_id'])->first();

                if (!$inventory) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "No inventory found for product ID {$item['product_id']}"
                    ], 400);
                }

                if ($inventory->quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Insufficient stock for product ID {$item['product_id']}"
                    ], 400);
                }

                // Deduct stock
                $inventory->quantity -= $item['quantity'];
                $inventory->save();

                StockMovement::create([
                    'product_id'     => $item['product_id'],
                    'warehouse_id'   => $inventory->warehouse_id,
                    'movement_type'  => 'out',
                    'quantity'       => $item['quantity'],
                    'reason'         => 'eCom Sale',
                    'reference_type' => 'sale',
                    'reference_id'   => $sale->id,
                    'moved_at'       => Carbon::now(),
                    'created_by'     => $user?->id,
                ]);
            }

            $sale->update([
                'total_amount' => $totalAmount
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Sale completed successfully',
                'sale_id' => $sale->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to complete sale',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
