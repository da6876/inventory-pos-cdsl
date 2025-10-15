<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        return view('admin.product.product.index');
    }

    public function create(){
        return view('admin.product.product.create');
    }

    public function edit($id)
    {
        return view('admin.product.product.update', compact('id'));
    }

    public function getData(Request $request)
    {
        $query = Product::query()
            ->select('products.id', 'brands.name as brand_name','subcategories.name as subcat_name','categories.name as categorie_name','products.name', 'products.description', 'products.status')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('subcategories', 'subcategories.id', '=', 'products.subcategory_id')
            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
            ->where('products.status', '!=', 'D');

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('products.name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        $totalData = Product::where('products.status', '!=', 'D')->count();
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
    public function getProductSelect(Request $request)
    {
        $categorys = Product::select('id', 'name')->orderBy('name')->get();
        return response()->json($categorys);
    }
    public function getProductFromInventory()
    {
        $categorys = Product::select('products.id as product_id', 'products.name as product_name','products.price as product_price',
            'pi.id as inventory_id','pi.price1','pi.price2','pi.price3')
            ->leftjoin('product_inventory as pi','pi.product_id','=','products.id')
            ->orderBy('name')->get();
        return response()->json($categorys);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:products,name',
            'description' => 'nullable|string',
            'sku' => 'required',
            'supplier_id' => 'required',
            'brand_id' => 'required',
            'product_type_id' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'price' => 'required',
            'cost' => 'required',
            'stock_quantity' => 'nullable',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $imageUrl = $request-image;
        } catch (\Exception $e) {
            return response()->json(['error' => 'Image download failed.'], 500);
        }
    
        // Get original extension or default
        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
    
        // Generate a unique file name
        $filename = Str::uuid() . '.' . $extension;
    
        // Define path relative to public
        $relativePath = 'assets/product_image/' . $filename;
    
        // Absolute path to save image
        $fullPath = public_path($relativePath);
    
        // Save the image
        file_put_contents($fullPath, $imageContents);
    
        // Generate full URL
        $imageUrl = url($relativePath);

        $product = Product::create($request->only('name', 'description', 'sku',
            'supplier_id','brand_id', 'product_type_id', 'category_id','subcategory_id',
            'price','cost','stock_quantity', 'status'));

        return response()->json(['message' => 'Product created successfully', 'product' => $product]);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:products,name,' . $product->id,
            'description' => 'nullable|string',
            'sku' => 'required',
            'supplier_id' => 'required',
            'brand_id' => 'required',
            'product_type_id' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'price' => 'required',
            'cost' => 'required',
            'stock_quantity' => 'nullable',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $product->update($request->only('name', 'description', 'sku',
            'supplier_id','brand_id', 'product_type_id', 'category_id','subcategory_id',
            'price','cost','stock_quantity', 'status'));

        return response()->json(['message' => 'Product updated successfully', 'product' => $product]);
    }
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->status = 'D';
        $product->save();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
