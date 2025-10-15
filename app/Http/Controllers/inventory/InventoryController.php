<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use App\Models\inventory\purchase\ProductInventory;
use App\Models\inventory\purchase\PurchaseOrder;
use App\Models\stock\StockMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{

    public function stock(){
        return view('admin.inventory.stockoverview');
    }

    public function stockOverview(Request $request)
    {
        $query = PurchaseOrder::query()
            ->with('supplier', 'warehouse') // eager load related tables
            ->where('status', '!=', 'D');  // exclude deleted/cancelled if 'D'

        // --- Filters ---

        // Supplier filter
        if ($request->has('supplier_id') && $request->supplier_id !== '') {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Warehouse filter
        if ($request->has('warehouse_id') && $request->warehouse_id !== '') {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Status filter
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->has('start_date') && $request->has('end_date') && $request->start_date !== '' && $request->end_date !== '') {
            $query->whereBetween('order_date', [$request->start_date, $request->end_date]);
        }

        // Clone for filtered count
        $filteredQuery = clone $query;

        $totalData = PurchaseOrder::count();
        $totalFiltered = $filteredQuery->count();

        // Pagination
        $data = $filteredQuery
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->orderBy('order_date', 'desc')
            ->get();

        // Format data for frontend
        $formattedData = $data->map(function ($order) {
            return [
                'id' => $order->id,
                'supplier_name' => $order->supplier->name ?? '',
                'warehouse_name' => $order->warehouse->name ?? '',
                'order_date' => $order->order_date->format('Y-m-d'),
                'received_date' => $order->received_date ? $order->received_date->format('Y-m-d') : '-',
                'total_amount' => number_format($order->total_amount, 2),
                'status' => $order->status,
                'payment_status' => $order->payment_status,
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw', 1)),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $formattedData,
        ]);
    }

    public function stockMov()
    {
        return view('admin.inventory.stockmovements');
    }

    public function stockMovements(Request $request)
    {
        $query = StockMovement::with('product', 'warehouse');

        // --- Filters ---
        if ($request->product_id && $request->product_id !== '') {
            $query->where('product_id', $request->product_id);
        }
        if ($request->warehouse_id && $request->warehouse_id !== '') {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->reference_type && $request->reference_type !== '') {
            $query->where('reference_type', $request->reference_type);
        }
        if ($request->date_from && $request->date_to) {
            $query->whereBetween('moved_at', [$request->date_from, $request->date_to]);
        }

        // Clone for filtered count
        $filteredQuery = clone $query;

        $totalData = StockMovement::count();
        $totalFiltered = $filteredQuery->count();

        // Pagination
        $data = $filteredQuery
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->orderBy('moved_at', 'desc')
            ->get();

        // Format for frontend
        $formattedData = $data->map(function ($movement) {
            return [
                'id'             => $movement->id,
                'product_name'   => $movement->product->name ?? '',
                'warehouse_name' => $movement->warehouse->name ?? '',
                'movement_type'  => ucfirst($movement->movement_type), // In / Out / Return
                'quantity'       => $movement->quantity,
                'reason'         => $movement->reason,
                'reference_type' => ucfirst($movement->reference_type ?? '-'),
                'reference_id'   => $movement->reference_id ?? '-',
                'moved_at'       => $movement->moved_at->format('Y-m-d H:i'),
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw', 1)),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $formattedData,
        ]);
    }

}
