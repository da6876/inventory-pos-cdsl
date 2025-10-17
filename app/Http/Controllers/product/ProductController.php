<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\product\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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
        $categorys = Product::select('products.id as product_id', 'products.name as product_name','products.price as product_price','products.image',
            'pi.id as inventory_id','pi.price1','pi.price2','pi.price3')
            ->leftjoin('product_inventory as pi','pi.product_id','=','products.id')
            ->orderBy('name')->get();
        return response()->json($categorys);
    }

    public function getFilteredProducts(Request $request)
    {
        $query = Product::with(['category', 'productType']) // eager load relations
        ->select(
            'products.id as product_id',
            'products.name as product_name',
            'products.price as product_price',
            'products.image',
            'products.category_id',
            'products.product_type_id',
            'pi.id as inventory_id',
            'pi.price1',
            'pi.price2',
            'pi.price3'
        )->leftJoin('product_inventory as pi', 'pi.product_id', '=', 'products.id');
        if ($request->filled('name')) {
            $query->where('products.name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->filled('product_type_id')) {
            $query->where('products.product_type_id', $request->product_type_id);
        }
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('products.price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('products.price', 'desc');
                    break;
                case 'name_desc':
                    $query->orderBy('products.name', 'desc');
                    break;
                default: // name_asc
                    $query->orderBy('products.name', 'asc');
                    break;
            }
        }
        $products = $query->orderBy('products.name')->get();
        return response()->json($products);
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
            'product_image' => 'required|image',  // validate image file
            'cost' => 'required',
            'stock_quantity' => 'nullable',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Handle file upload
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();

            // Save to public path or storage disk
            $file->move(public_path('assets/product_image'), $filename);

            $imagePath = 'assets/product_image/' . $filename;
            $image1fileUrl = url($imagePath);
        } else {
            return response()->json(['error' => 'Image is required.'], 422);
        }

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'sku' => $request->sku,
            'supplier_id' => $request->supplier_id,
            'brand_id' => $request->brand_id,
            'product_type_id' => $request->product_type_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'price' => $request->price,
            'cost' => $request->cost,
            'stock_quantity' => $request->stock_quantity,
            'status' => $request->status,
            'image' => $image1fileUrl,  // save image path in DB
        ]);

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
            'product_image' => 'nullable|image',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        if ($request->hasFile('product_image')) {
            if ($product->image && $product->image !== 'NO Image') {
                $oldImagePath = public_path($product->image);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
            $file = $request->file('product_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/product_image'), $filename);
            $imagePath = 'assets/product_image/' . $filename;
            $image1fileUrl = url($imagePath);
            $product->image = $image1fileUrl;
        }
        $product->update($request->only(
            'name', 'description', 'sku', 'supplier_id', 'brand_id',
            'product_type_id', 'category_id', 'subcategory_id',
            'price', 'cost', 'stock_quantity', 'status'
        ));
        $product->save();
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
