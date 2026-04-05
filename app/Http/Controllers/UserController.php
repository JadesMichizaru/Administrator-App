<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    public function index() {
        $users = User::paginate(10);

        return response()->json([
            'messages' => 'Berhasil mendapatkan hanya 10 data',
            'data' => UserResource::collection($users),
        ]);
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|min:6|unique:users,username|alpha_num',
            'name' => 'sometimes|string',
            'password' => 'required|string|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user->update([
            'username' => $request->username,
            'name' => $request->name ?? 'Budi',
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'data' => new UserResource($user),
            'message' => 'User Berhasil di Perbaharui',
        ], 200);
    }
}
