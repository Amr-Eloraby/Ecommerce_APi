<?php

namespace App\Http\Controllers\Api;

use App\Helper\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    public function show()
    {
        $categories= Category::all();
        if ($categories->isEmpty()) {
            return ApiResponse::sendResponse(404, 'No categories found', []);
        }
        return ApiResponse::sendResponse(200, 'Categories retrieved successfully', CategoryResource::collection($categories));
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ],[],[
            'name' => 'Category Name',
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse(422, 'Validation Error', $validator->errors());
        }
        if(!Auth::check() || Auth::user()->role_id != 1){
            return ApiResponse::sendResponse(403, 'Only the admin can do that', []);
        }
        if(Auth::user()->role_id == 1){
            $category = Category::create([
                'name' => $request->name,
            ]);
            return ApiResponse::sendResponse(201, 'Category created successfully', new CategoryResource($category));
        }

    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ],[],[
            'name' => 'Category Name',
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse(422, 'Validation Error', $validator->messages()->all());
        }

        if(!Auth::check() || Auth::user()->role_id != 1){
            return ApiResponse::sendResponse(403, 'Only the admin can do that', []);
        }
        if(Auth::user()->role_id == 1){
            $category = Category::find($id);
            if (!$category) {
                return ApiResponse::sendResponse(404, 'Category not found', []);
            }
            $category->update([
                'name' => $request->name,
            ]);
            return ApiResponse::sendResponse(200, 'Category updated successfully', new CategoryResource($category));
        }
    }

    public function delete($id)
    {
        if(!Auth::check() || Auth::user()->role_id != 1){
            return ApiResponse::sendResponse(403, 'Only the admin can do that', []);
        }
        if(Auth::user()->role_id == 1){
            $category = Category::find($id);
            if (!$category) {
                return ApiResponse::sendResponse(404, 'Category not found', []);
            }
            $category->delete();
            return ApiResponse::sendResponse(200, 'Category deleted successfully', []);
        }
    }
}
