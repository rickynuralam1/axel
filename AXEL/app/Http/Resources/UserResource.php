<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'nidn' => $this->nidn,
            'nik' => $this->nik,
            'academic_position' => $this->academic_position,
            'study_program' => $this->study_program,
            'university' => $this->university,
            'created_at' => $this->created_at,
        ];
    }
}
