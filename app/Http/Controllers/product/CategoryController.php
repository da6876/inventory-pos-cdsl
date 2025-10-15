<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\Category;
use App\Models\supplier\Supplier;
use App\Models\warehouse\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index(){
        return view('admin.product.category.index');
    }

    public function create(){
        return view('admin.product.category.create');
    }

    public function edit($id)
    {
        return view('admin.product.category.update', compact('id'));
    }

    public function getData(Request $request)
    {
        $query = Category::query()
            ->select('id', 'name', 'description', 'status')
            ->where('status', '!=', 'D');

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        $totalData = Category::where('status', '!=', 'D')->count();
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
    public function getCategorySelect(Request $request)
    {
        $categorys = Category::select('id', 'name')->orderBy('name')->get();
        return response()->json($categorys);
    }
    public function getSupplierSelect(Request $request)
    {
        $categorys = Supplier::select('id', 'company_name as name', 'contact_person')->orderBy('company_name')->get();
        return response()->json($categorys);
    }
    public function getWarehouseSelect(Request $request)
    {
        $categorys = Warehouse::select('id', 'name')->orderBy('name')->get();
        return response()->json($categorys);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name',
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category = Category::create($request->only('name', 'description', 'status'));

        return response()->json(['message' => 'Category created successfully', 'category' => $category]);
    }

    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($category);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category->update($request->only('name', 'description', 'status'));

        return response()->json(['message' => 'Category updated successfully', 'category' => $category]);
    }
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->status = 'D';
        $category->save();

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
