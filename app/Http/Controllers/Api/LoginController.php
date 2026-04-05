<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\UserResource;

class LoginController extends Controller
{
    public function __invoke(Request $request) {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'name' => 'sometimes|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
                'status' => 'error'
            ], 422);
        }

        $credentials = $request->only('username', 'name', 'password');

        if(!Auth::attempt($credentials)) {
            return response()->json([
                'success' => 'error',
                'message' => 'Username or Password incorrect'
            ], 422);
        }


        $users = Auth::user();
        $tokens = $users->createToken('auth-token')->plainTextToken;


        return response()->json([
            'messages' => 'Login Successful',
            'data' => [
                'users' => new UserResource($users),
                'tokens' => $tokens
            ],
        ], 200);
    }
}
