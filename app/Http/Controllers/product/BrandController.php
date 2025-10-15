<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{

    public function index(){
        return view('admin.product.brand.index');
    }

    public function create(){
        return view('admin.product.brand.create');
    }

    public function edit($id)
    {
        return view('admin.product.brand.update', compact('id'));
    }

    public function getData(Request $request)
    {
        $query = Brand::query()
            ->select('id', 'name', 'description', 'status')
            ->where('status', '!=', 'D');

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        $totalData = Brand::where('status', '!=', 'D')->count();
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
    public function getBrandSelect(Request $request)
    {
        $categorys = Brand::select('id', 'name')->orderBy('name')->get();
        return response()->json($categorys);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:brands,name',
            'description' => 'nullable|string',
            'logo_url' => 'nullable|url',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $brand = Brand::create($request->only('name', 'description', 'logo_url', 'status'));

        return response()->json(['message' => 'Brand created successfully', 'brand' => $brand]);
    }

    public function show($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'Brand not found'], 404);
        }

        return response()->json($brand);
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'Brand not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:brands,name,' . $brand->id,
            'description' => 'nullable|string',
            'logo_url' => 'nullable|url',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $brand->update($request->only('name', 'description', 'logo_url', 'status'));

        return response()->json(['message' => 'Brand updated successfully', 'brand' => $brand]);
    }
    public function destroy($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'Brand not found'], 404);
        }

        $brand->status = 'D';
        $brand->save();

        return response()->json(['message' => 'Brand deleted successfully']);
    }
}
