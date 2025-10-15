<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\Brand;
use App\Models\product\Category;
use App\Models\product\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubCategoryController extends Controller
{
    public function index(){
        return view('admin.product.subcategory.index');
    }

    public function create(){
        return view('admin.product.subcategory.create');
    }

    public function edit($id)
    {
        return view('admin.product.subcategory.update', compact('id'));
    }

    public function getData(Request $request)
    {
        $query = SubCategory::query()
            ->select('subcategories.id', 'categories.name as categorie_name','subcategories.name', 'subcategories.description', 'subcategories.status')
            ->join('categories', 'subcategories.category_id', '=', 'categories.id')
            ->where('subcategories.status', '!=', 'D');

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('subcategories.name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        $totalData = SubCategory::where('subcategories.status', '!=', 'D')->count();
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
    public function getSubCategorySelect(Request $request)
    {
        $categorys = SubCategory::select('id', 'name')
            ->where('category_id', '=', $request->category_id)
            ->orderBy('name')
            ->get();

        return response()->json($categorys);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:subcategories,name',
            'description' => 'nullable|string',
            'category_id' => 'required',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subcategory = SubCategory::create($request->only('name', 'category_id', 'description', 'status'));

        return response()->json(['message' => 'SubCategory created successfully', 'subcategory' => $subcategory]);
    }

    public function show($id)
    {
        $subcategory = SubCategory::find($id);

        if (!$subcategory) {
            return response()->json(['message' => 'SubCategory not found'], 404);
        }

        return response()->json($subcategory);
    }

    public function update(Request $request, $id)
    {
        $subcategory = SubCategory::find($id);

        if (!$subcategory) {
            return response()->json(['message' => 'SubCategory not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:subcategories,name,' . $subcategory->id,
            'description' => 'nullable|string',
            'status' => 'required',
            'category_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subcategory->update($request->only('name','category_id', 'description', 'status'));

        return response()->json(['message' => 'SubCategory updated successfully', 'subcategory' => $subcategory]);
    }
    public function destroy($id)
    {
        $subcategory = SubCategory::find($id);

        if (!$subcategory) {
            return response()->json(['message' => 'SubCategory not found'], 404);
        }

        $subcategory->status = 'D';
        $subcategory->save();

        return response()->json(['message' => 'SubCategory deleted successfully']);
    }
}
