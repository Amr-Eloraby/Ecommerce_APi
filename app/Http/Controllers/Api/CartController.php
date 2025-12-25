<?php

namespace App\Http\Controllers\Api;

use App\Helper\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function show()
    {
        if(Auth::check() && Auth::user()->role_id == 3){ // Assuming '3' is the role_id for 'Customer'
            $user = Auth::user();
            $cartItems = Cart::where('user_id', $user->id)->get();
            if(!$cartItems){
                return ApiResponse::sendResponse(404, 'No items in cart', []);
            }
            return ApiResponse::sendResponse(200, 'Cart items retrieved successfully', CartResource::collection($cartItems));
        } else if(Auth::check() && Auth::user()->role_id != 3){
            return ApiResponse::sendResponse(403, 'The registered account must be a customer account.', []);
        }else{
            return ApiResponse::sendResponse(401, 'You are not authorized to access this resource.', []);
        }

    }

    public function add(Request $request)
    {       
        if(Auth::check() && Auth::user()->role_id == 3){ // Assuming '3' is the role_id for 'Customer'
                $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
            ],
            [
                'product_id.required' => 'Product ID is required',
                'product_id.exists' => 'Product does not exist',
                'quantity.required' => 'Quantity is required',
                'quantity.integer' => 'Quantity must be an integer',
                'quantity.min' => 'Quantity must be at least 1',
            ],[
                'product_id' => 'Product ID',
                'quantity' => 'Quantity',
            ]);
            if ($validator->fails()) {
                return ApiResponse::sendResponse(422, 'Validation Error', $validator->errors());
            }
            $product=Product::findOrFail($request->product_id);
            $cartItem = Cart::where('user_id', Auth::id())->where('product_id', $request->product_id)->first();
            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $cartItem->quantity + $request->quantity,
                    'price' => $product->price * ($cartItem->quantity + $request->quantity),
                ]);
            } else {
                $cartItem = Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                    'price' => $product->price * $request->quantity,
                ]);
            }          
            return ApiResponse::sendResponse(201, 'Item added to cart successfully', new CartResource($cartItem));
        } else if(Auth::check() && Auth::user()->role_id != 3){
            return ApiResponse::sendResponse(403, 'The registered account must be a customer account.', []);
        }else{
            return ApiResponse::sendResponse(401, 'You are not authorized to access this resource.', []);
        }
    }
    
    public function remove($id)
    {
        if(Auth::check() && Auth::user()->role_id == 3){ // Assuming '3' is the role_id for 'Customer'
            $cartItem = Cart::where('user_id', Auth::id())->where('id', $id)->first();
            if (!$cartItem) {
                return ApiResponse::sendResponse(404, 'Cart item not found', []);
            }
            $cartItem->delete();
            return ApiResponse::sendResponse(200, 'Item removed from cart successfully', []);
        } else if(Auth::check() && Auth::user()->role_id != 3){
            return ApiResponse::sendResponse(403, 'The registered account must be a customer account.', []);
        }else{
            return ApiResponse::sendResponse(401, 'You are not authorized to access this resource.', []);
        }
    }
}
