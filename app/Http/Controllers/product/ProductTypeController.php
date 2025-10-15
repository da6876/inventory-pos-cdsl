<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\ProductType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductTypeController extends Controller
{

    public function index(){
        return view('admin.product.producttype.index');
    }

    public function create(){
        return view('admin.product.producttype.create');
    }

    public function edit($id)
    {
        return view('admin.product.producttype.update', compact('id'));
    }

    public function getData(Request $request)
    {
        $query = ProductType::query()
            ->select('id', 'name', 'description', 'status')
            ->where('status', '!=', 'D');

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        $totalData = ProductType::where('status', '!=', 'D')->count();
        $totalFiltered = $filteredQuery->count();

        $data = $filteredQuery
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        return response()->json([
            'draw' => intval($request->input('draw', 1)),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ]);
    }
    public function getProductTypeSelect(Request $request)
    {
        $producttypes = ProductType::select('id', 'name')->orderBy('name')->get();
        return response()->json($producttypes);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:product_types,name',
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $producttype = ProductType::create($request->only('name', 'description', 'status'));

        return response()->json(['message' => 'ProductType created successfully', 'producttype' => $producttype]);
    }

    public function show($id)
    {
        $producttype = ProductType::find($id);

        if (!$producttype) {
            return response()->json(['message' => 'ProductType not found'], 404);
        }

        return response()->json($producttype);
    }

    public function update(Request $request, $id)
    {
        $producttype = ProductType::find($id);

        if (!$producttype) {
            return response()->json(['message' => 'ProductType not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:product_types,name,' . $producttype->id,
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $producttype->update($request->only('name', 'description', 'status'));

        return response()->json(['message' => 'ProductType updated successfully', 'producttype' => $producttype]);
    }
    public function destroy($id)
    {
        $producttype = ProductType::find($id);

        if (!$producttype) {
            return response()->json(['message' => 'ProductType not found'], 404);
        }

        $producttype->status = 'D';
        $producttype->save();

        return response()->json(['message' => 'ProductType deleted successfully']);
    }
}
