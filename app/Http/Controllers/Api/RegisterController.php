<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function __invoke(Request $request) {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username|alpha_num',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
                'status' => 'error'
            ], 422);
        }

        $users = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'password' => bcrypt($request->password),
        ]);

        $tokens = $users->createToken('auth-token')->plainTextToken;

        return response()->json([
            'messages' => 'User Successfully Registered',
            'data' => [
                'users' => $users,
                'tokens' => $tokens
            ],
        ], 201);
    }
}
