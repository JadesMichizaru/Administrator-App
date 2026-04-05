<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ProductResource;
use App\Models\Products;

class ProductController extends Controller
{
    public function index() {
        $product = Products::with('companies', 'categories')->paginate(10);

        if($product->isEmpty()) {
            return response()->json([
                'status' => 'Not Found',
                'messages' => 'Produk masih kosong',
            ], 404);
        }

        return response()->json([
            'messages' => 'Mendapatkan total 10 products',
            'data' => ProductResource::collection($product),
        ], 200);
    }


    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|integer|exists:companies,id',
            'category_id' => 'required|integer|exists:categories,id',
            'gtin' => 'required|string|unique:products,gtin',
            'name_en' => 'required|string',
            'name_fr' => 'sometimes|string',
            'desc_en' => 'required|string|max:255',
            'desc_fr' => 'sometimes|string',
            'brand' => 'required|string',
            'origin' => 'required|string',
            'gross_weight' => 'required|string',
            'weight_unit' => 'required|in:kg,tons,pound,gram,ons',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
            ], 422);
        }

        $products = Products::create([
            'company_id' => $request->company_id,
            'category_id' => $request->category_id,
            'gtin' => $request->gtin,
            'name_en' => $request->name_en,
            'name_fr' => $request->name_fr,
            'desc_en' => $request->desc_en,
            'desc_fr' => $request->desc_fr,
            'brand' => $request->brand,
            'origin' => $request->origin,
            'gross_weight' => $request->gross_weight,
            'weight_unit' => $request->weight_unit,
            'is_hidden' => false,
        ]);

        return response()->json([
            'messages' => 'Data produk berhasil dibuat',
            'data' => new ProductResource($products)
        ], 201);
    }

    public function show($gtin) {
        $product = Products::with('companies')->where('gtin', $gtin)->first();

        if(!$product || $product->is_hidden || !$product->companies->is_active) {
            return response()->json([
                'data' => 'Produk tidak ditemukan atau perusahaan sedang dinonaktifkan'
            ], 404);
        }

        return response()->json([
                    'data' => [
                        'name' => [
                            'en' => $product->name_en,
                            'fr' => $product->name_fr
                        ],
                        'gtin' => $product->gtin,
                        'brand' => $product->brand,
                        'description' => [
                            'en' => $product->desc_en,
                            'fr' => $product->desc_fr
                        ],
                        'company' => [
                            'name' => $product->companies->name,
                            'email' => $product->companies->email
                        ]
                    ]
                ]);
    }

    public function update(Request $request, $id) {
        $products = Products::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'company_id' => 'sometimes|integer|exists:companies,id',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'gtin' => 'sometimes|string|unique:products,gtin',
            'name_en' => 'sometimes|string',
            'name_fr' => 'sometimes|string',
            'desc_en' => 'sometimes|string|max:255',
            'desc_fr' => 'sometimes|string',
            'brand' => 'sometimes|string',
            'origin' => 'sometimes|string',
            'gross_weight' => 'sometimes|string',
            'weight_unit' => 'sometimes|in:kg,tons,pound,gram,ons',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
            ], 422);
        }

        $dateToUpdate = array_filter($request->only([
            'company_id',
            'category_id',
            'gtin',
            'name_en',
            'name_fr',
            'desc_en',
            'desc_fr',
            'brand',
            'origin',
            'gross_weight',
            'weight_unit',
        ])
        );

        $products->update($dateToUpdate);

        return response()->json([
            'messages' => 'Data produk telah diperbaharui',
            'data' => $products,
        ], 200);
    }

}
