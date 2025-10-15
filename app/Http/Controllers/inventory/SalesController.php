<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use App\Models\inventory\pos\PosSale;
use App\Models\inventory\pos\PosSaleItem;
use App\Models\inventory\purchase\ProductInventory;
use App\Models\stock\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function pos(){
        return view('admin.sales.pos');
    }
    public function invoice($saleId)
    {
        $sale = PosSale::with(['terminal', 'user', 'items.product'])->findOrFail($saleId);

        return view('admin.sales.invoice', compact('sale'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:cash,card,mobile',
            'terminal_id' => 'nullable|exists:pos_terminals,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $totalAmount = 0;
    
            $sale = PosSale::create([
                'terminal_id' => '1',
                'user_id' => auth()->id(),
                'sale_datetime' => now(),
                'total_amount' => 0,
                'payment_method' => $validated['payment_method'],
            ]);
    
            foreach ($validated['items'] as $item) {
                $lineTotal = $item['quantity'] * $item['price'];
                $totalAmount += $lineTotal;
    
                PosSaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                ]);
    
                // Fetch inventory record to get warehouse info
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
                    'reason'         => 'POS Sale',
                    'reference_type' => 'sale',
                    'reference_id'   => $sale->id,
                    'moved_at'       => now(),
                    'created_by'     => auth()->id(), // If you use audit columns
                ]);
            }
    
            // Update total on sale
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

    public function online(){
        return view('admin.sales.online');
    }
    public function returns(){
        return view('admin.sales.retrun');
    }
}
