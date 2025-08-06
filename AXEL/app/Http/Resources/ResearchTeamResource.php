<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResearchTeamResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'research_project_id' => new ResearchProjectResource($this->whenLoaded('researchProject')),
            'name' => $this->name,
            'researcher_type' => $this->researcher_type,
            'position' => $this->position,
            'study_program' => $this->study_program,
            'phone' => $this->phone,
            'email' => $this->email,
            'nik' => $this->nik,
            'nidn' => $this->nidn,
            'created_at' => $this->created_at,
            'jabatan_anggota' => $this->jabatan_anggota,
        ];
    }
}
