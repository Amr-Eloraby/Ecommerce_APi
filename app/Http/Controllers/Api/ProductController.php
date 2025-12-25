<?php

namespace App\Http\Controllers\Api;

use App\Helper\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function show()
    {
        $products = Product::all();
        return ApiResponse::sendResponse(200, 'Products retrieved successfully', ProductResource::collection($products));
    }

    public function showById($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found');
        }
        return ApiResponse::sendResponse(200, 'Product retrieved successfully', new ProductResource($product));
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'seller_id' => 'required|exists:users,id,role_id,1',
            'image' => 'nullable|image|max:2048',
        ],[
            'seller_id.exists' => 'The selected seller is invalid or not an Admin.',
        ],
        [
            'name' => 'Product Name',
            'description' => 'Product Description',
            'price' => 'Product Price',
            'stock' => 'Product Stock',
            'category_id' => 'Category',
            'seller_id' => 'Seller',
            'image' => 'Product Image',
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse(422, 'Validation Error', $validator->messages()->all());
        }
        $product = Product::create($request->all());
        return ApiResponse::sendResponse(201, 'Product created successfully', new ProductResource($product));

    }

    // Updating an existing product is not currently working.
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'stock' => 'sometimes|integer',
            'category_id' => 'sometimes|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return ApiResponse::sendResponse(200, 'Product updated successfully', new ProductResource($product));
    }

    public function delete($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found');
        }
        $product->delete();
        return ApiResponse::sendResponse(200, 'Product deleted successfully');
    }
}
