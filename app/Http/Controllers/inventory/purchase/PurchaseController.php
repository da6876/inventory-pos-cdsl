<?php

namespace App\Http\Controllers\inventory\purchase;

use App\Http\Controllers\Controller;
use App\Models\inventory\purchase\ProductInventory;
use App\Models\inventory\purchase\PurchaseOrder;
use App\Models\inventory\purchase\PurchaseOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\stock\StockMovement;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(){
        return view('admin.purchase.index');
    }

    public function create(){
        return view('admin.purchase.create');
    }

    public function edit($id){
        return view('admin.purchase.update', compact('id'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'received_date' => 'nullable|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,ordered,partially_received,received,cancelled',
            'payment_status' => 'required|in:unpaid,partial,paid',
            'remarks' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.ordered_qty' => 'required|integer|min:1',
            'items.*.received_qty' => 'nullable|integer|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $purchaseOrder = PurchaseOrder::create([
                'supplier_id'     => $request->supplier_id,
                'warehouse_id'    => $request->warehouse_id,
                'order_date'      => $request->order_date,
                'received_date'   => $request->received_date,
                'total_amount'    => $request->total_amount,
                'status'          => $request->status,
                'payment_status'  => $request->payment_status,
                'remarks'         => $request->remarks,
                'created_by'      => auth()->id(),
            ]);

            $stockMovementCreated = false;

            foreach ($request->items as $item) {
                $purchaseItem = PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id'        => $item['product_id'],
                    'ordered_qty'       => $item['ordered_qty'],
                    'received_qty'      => $item['received_qty'] ?? 0,
                    'unit_price'        => $item['unit_price'],
                    'total_price'       => $item['total_price'],
                ]);

                // Only create StockMovement if status is partially_received or received
                if (in_array($purchaseOrder->status, ['partially_received', 'received']) && !empty($item['received_qty']) && $item['received_qty'] > 0) {
                    StockMovement::create([
                        'product_id'     => $item['product_id'],
                        'warehouse_id'   => $request->warehouse_id,
                        'movement_type'  => 'in',
                        'quantity'       => $item['received_qty'],
                        'reason'         => $purchaseOrder->status === 'received' ? 'Purchase fully received' : 'Purchase partially received',
                        'reference_type' => 'purchase', // matches ENUM
                        'reference_id'   => $purchaseOrder->id,
                        'moved_at'       => now(),
                    ]);

                    // Update inventory
                    $inventory = ProductInventory::firstOrCreate(
                        ['product_id' => $item['product_id'], 'warehouse_id' => $request->warehouse_id],
                        ['quantity' => 0]
                    );
                    $inventory->quantity += $item['received_qty'];
                    $inventory->save();

                    $stockMovementCreated = true;
                }
            }

            DB::commit();

            $message = $stockMovementCreated
                ? 'Purchase order created and added to stock.'
                : 'Purchase order created.';

            return response()->json([
                'message' => $message,
                'purchase_order' => $purchaseOrder->load('items'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create purchase order.', 'debug' => $e->getMessage()], 500);
        }
    }

    public function getData(Request $request)
    {
        $query = PurchaseOrder::query()
            ->with('supplier', 'warehouse')
            ->select('id','po_number', 'supplier_id', 'warehouse_id', 'order_date', 'received_date', 'total_amount', 'status', 'payment_status')
            ->where('status', '!=', 'D');

        if ($request->has('supplier_id') && $request->input('supplier_id') !== '') {
            $query->where('supplier_id', $request->input('supplier_id'));
        }

        // Filter by warehouse
        if ($request->has('warehouse_id') && $request->input('warehouse_id') !== '') {
            $query->where('warehouse_id', $request->input('warehouse_id'));
        }

        // Filter by status
        if ($request->has('status') && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('order_date', [$request->start_date, $request->end_date]);
        }

        $filteredQuery = clone $query;

        $totalData = PurchaseOrder::count();
        $totalFiltered = $filteredQuery->count();

        $data = $filteredQuery
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->orderBy('order_date', 'desc')
            ->get();

        return response()->json([
            'draw' => intval($request->input('draw', 1)),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $purchase = PurchaseOrder::with(['supplier:id,company_name', 'warehouse:id,name', 'items.product:id,name'])
            ->findOrFail($id);

        $data = [
            'id'             => $purchase->id,
            'supplier'       => [
                'id'   => $purchase->supplier->id,
                'name' => $purchase->supplier->name,
            ],
            'warehouse'      => [
                'id'   => $purchase->warehouse->id,
                'name' => $purchase->warehouse->name,
            ],
            'order_date'     => $purchase->order_date,
            'received_date'  => $purchase->received_date,
            'status'         => $purchase->status,
            'payment_status' => $purchase->payment_status,
            'remarks'        => $purchase->remarks,
            'total_amount'   => $purchase->total_amount,
            'items'          => $purchase->items->map(function ($item) {
                return [
                    'id'           => $item->id,
                    'product'      => [
                        'id'   => $item->product->id,
                        'name' => $item->product->name,
                    ],
                    'ordered_qty'  => (int) $item->ordered_qty,
                    'received_qty' => (int) $item->received_qty,
                    'pending_qty'  => (int) ($item->ordered_qty - $item->received_qty),
                    'unit_price'   => (float) $item->unit_price,
                    'total_price'  => (float) $item->total_price,
                ];
            }),
        ];

        return response()->json($data);
    }
    public function update(Request $request, $id)
    {
        $purchaseOrder = PurchaseOrder::with('items')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'received_date' => 'nullable|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,ordered,partially_received,received,cancelled',
            'payment_status' => 'required|in:unpaid,partial,paid',
            'remarks' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.ordered_qty' => 'required|integer|min:1',
            'items.*.received_qty' => 'nullable|integer|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $purchaseOrder->update([
                'supplier_id'     => $request->supplier_id,
                'warehouse_id'    => $request->warehouse_id,
                'order_date'      => $request->order_date,
                'received_date'   => $request->received_date,
                'total_amount'    => $request->total_amount,
                'status'          => $request->status,
                'payment_status'  => $request->payment_status,
                'remarks'         => $request->remarks,
            ]);

            // Remove existing items and stock movements
            foreach ($purchaseOrder->items as $item) {
                // Revert inventory
                if (in_array($purchaseOrder->status, ['partially_received', 'received']) && $item->received_qty > 0) {
                    $inventory = ProductInventory::where('product_id', $item->product_id)
                        ->where('warehouse_id', $purchaseOrder->warehouse_id)
                        ->first();

                    if ($inventory) {
                        $inventory->quantity -= $item->received_qty;
                        $inventory->save();
                    }

                    StockMovement::where('reference_type', 'purchase')
                        ->where('reference_id', $purchaseOrder->id)
                        ->where('product_id', $item->product_id)
                        ->delete();
                }

                $item->delete();
            }

            $stockMovementCreated = false;

            // Recreate items and stock movements
            foreach ($request->items as $item) {
                $purchaseItem = PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id'        => $item['product_id'],
                    'ordered_qty'       => $item['ordered_qty'],
                    'received_qty'      => $item['received_qty'] ?? 0,
                    'unit_price'        => $item['unit_price'],
                    'total_price'       => $item['total_price'],
                ]);

                if (in_array($purchaseOrder->status, ['partially_received', 'received']) && !empty($item['received_qty']) && $item['received_qty'] > 0) {
                    StockMovement::create([
                        'product_id'     => $item['product_id'],
                        'warehouse_id'   => $request->warehouse_id,
                        'movement_type'  => 'in',
                        'quantity'       => $item['received_qty'],
                        'reason'         => $purchaseOrder->status === 'received' ? 'Purchase fully received' : 'Purchase partially received',
                        'reference_type' => 'purchase',
                        'reference_id'   => $purchaseOrder->id,
                        'moved_at'       => now(),
                    ]);

                    $inventory = ProductInventory::firstOrCreate(
                        ['product_id' => $item['product_id'], 'warehouse_id' => $request->warehouse_id],
                        ['quantity' => 0]
                    );

                    $inventory->quantity += $item['received_qty'];
                    $inventory->save();

                    $stockMovementCreated = true;
                }
            }

            DB::commit();

            $message = $stockMovementCreated
                ? 'Purchase order updated and stock adjusted.'
                : 'Purchase order updated.';

            return response()->json([
                'message' => $message,
                'purchase_order' => $purchaseOrder->load('items'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to update purchase order.', 'debug' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $purchaseOrder = PurchaseOrder::with('items')->findOrFail($id);
        DB::beginTransaction();
        try {
            if (in_array($purchaseOrder->status, ['partially_received', 'received'])) {
                foreach ($purchaseOrder->items as $item) {
                    if ($item->received_qty > 0) {
                        $inventory = ProductInventory::where('product_id', $item->product_id)
                            ->where('warehouse_id', $purchaseOrder->warehouse_id)
                            ->first();

                        if ($inventory) {
                            $inventory->quantity -= $item->received_qty;
                            $inventory->save();
                        }

                        StockMovement::where('reference_type', 'purchase')
                            ->where('reference_id', $purchaseOrder->id)
                            ->where('product_id', $item->product_id)
                            ->delete();
                    }
                }
            }
            $purchaseOrder->items()->delete();
            $purchaseOrder->delete();
            DB::commit();
            return response()->json(['message' => 'Purchase order deleted successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete purchase order.', 'debug' => $e->getMessage()], 500);
        }
    }

}
