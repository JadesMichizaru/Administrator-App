<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'owner_name' => $this->owner_name,
            'owner_mobile'=> $this->owner_mobile,
            'owner_email' => $this->owner_email,
            'contact_name' => $this->contact_name,
            'contact_mobile' => $this->contact_mobile,
            'contact_email' => $this->contact_email,
            'is_active' => (bool)$this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
