<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ReviewResource;
use App\Models\Reviews;

class ReviewController extends Controller
{
    public function index() {
        $reviews = Reviews::paginate(10);

        if($reviews->isEmpty()) {
            return response()->json([
                'messages' => 'Review tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'messages' => 'Berhasil mendapatkan 1 data reviews',
            'data' => ReviewResource::collection($reviews)
        ], 200);
    }

    public function show($id) {
        $review = Reviews::findOrFail($id);

        return response()->json([
            'messages' => 'Berhasil mendapatkan 1 data reviews',
            'data' => new ReviewResource($review)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'user_id' => 'required|integer|exists:users,id',
            'rating' => 'required|in:1,2,3,4,5',
            'review_text' => 'sometimes|string|max:255'
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
            ], 422);
        }

        $reviews = Reviews::create([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
        ]);

        return response()->json([
            'messages' => 'Anda telah menambahkan sebuah review',
            'data' => new ReviewResource($reviews)
        ], 201);
    }
}
