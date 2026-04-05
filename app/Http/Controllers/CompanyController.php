<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\CompanyResource;
use App\Models\Companies;

class CompanyController extends Controller
{
    public function index() {
        $company = Companies::paginate(10);

        return response()->json([
            'messages' => 'Berhasil mendapatkan 10 data perusahaan',
            'data' => CompanyResource::collection($company),
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|min:8',
            'email' => 'required|email|unique:companies,email',
            'owner_name' => 'required|string|max:255',
            'owner_mobile' => 'required|string|min:8',
            'owner_email' => 'required|email|unique:companies,owner_email',
            'contact_name' => 'required|string',
            'contact_mobile' => 'required|string|min:8',
            'contact_email' => 'required|email|unique:companies,contact_email',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
            ], 422);
        }

        $companies = Companies::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'owner_name' => $request->owner_name,
            'owner_mobile' => $request->owner_mobile,
            'owner_email' => $request->owner_email,
            'contact_name' => $request->contact_name,
            'contact_mobile' => $request->contact_mobile,
            'contact_email' => $request->contact_email,
            'is_active' => true,
        ]);

        return response()->json([
            'messages' => 'Data perusahaan berhasil dibuat',
            'data' => new CompanyResource($companies),
        ], 201);
    }

    public function update(Request $request, $id) {
        $company = Companies::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|min:8',
            'email' => 'sometimes|email|unique:companies,email',
            'owner_name' => 'sometimes|string|max:255',
            'owner_mobile' => 'sometimes|string|min:8',
            'owner_email' => 'sometimes|email|unique:companies,owner_email',
            'contact_name' => 'sometimes|string',
            'contact_mobile' => 'sometimes|string|min:8',
            'contact_email' => 'sometimes|email|unique:companies,contact_email',
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors(),
            ], 422);
        }

        $dateToUpdate = array_filter($request->only([
            'name',
            'address',
            'phone',
            'email',
            'owner_name',
            'owner_mobile',
            'owner_email',
            'contact_name',
            'contact_mobile',
            'contact_email',
        ]));

        $company->update($dateToUpdate);

        return response()->json([
            'messages' => 'Data perusahaan berhasil diperbaharui',
            'data' => $company,
        ], 200);
    }

    public function deactive($id) {
        $company = Companies::findOrFail($id);

        if(!$company->is_active) {
            return response()->json([
                'messages' => 'Perusahaan sudah dinonaktifkan'
            ], 400);
        }

        $company->is_active = false;
        $company->save();

        $company->products()->update(['is_hidden' => true]);

        return response()->json([
            'status' => 'success',
            'messages' => 'Perusahaan telah di nonaktifkan. semua produk yang ada akan disembunyikan dari publik. ',
        ], 200);
    }

    public function active($id) {
        $company = Companies::findOrFail($id);

        if($company->is_active) {
            return response()->json([
                'message' => 'Perusahaan telah aktif'
            ], 400);
        }

        $company->is_active = true;
        $company->save();

        $company->products()->update(['is_hidden' => false]);

        return response()->json([
            'status' => 'success',
            'messages' => 'Perusahaan telah diaktifkan kembali. Semua produk yang terkait akan dimunculkan kembali ke publik.',
        ], 200);
    }
}
