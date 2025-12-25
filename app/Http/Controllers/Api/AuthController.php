<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Validation\Rules;
use App\Helper\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
     

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => ['required','string','email'],
            'password' => ['required','string'],
        ],[],
        [
            'email' => 'Email',
            'password' => 'Password',
        ]);
        if($validator->fails()){
            return ApiResponse::sendResponse(422,"Validation Error",$validator->messages()->all());
        }
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $user = Auth::user();
            $data['name'] = $user->name;
            $data['email'] = $user->email;
            $data['token'] = $user->createToken('auth_token')->plainTextToken;
            return ApiResponse::sendResponse(200,"User Logged In Successfully",$data);
        }else{
            return ApiResponse::sendResponse(401,"Invalid Credentials",null);
        }
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return ApiResponse::sendResponse(200,"User Logged Out Successfully",null);
    }
}
