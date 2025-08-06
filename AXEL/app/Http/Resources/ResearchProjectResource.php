<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResearchProjectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'project_title' => $this->project_title,
            'research_start_date' => $this->research_start_date,
            'research_end_date' => $this->research_end_date,
            'funding_amount' => number_format($this->funding_amount, 2, '.', ''), // Pastikan format angka
            'spkp_number' => $this->spkp_number,
            'agreement_start_date' => $this->agreement_start_date,
            'agreement_end_date' => $this->agreement_end_date,
            'semester' => $this->semester,
            'academic_year' => $this->academic_year,
            'created_at' => optional($this->created_at)->format('Y-m-d H:i:s'),
            'updated_at' => optional($this->updated_at)->format('Y-m-d H:i:s'),
            'publications' => PublicationResource::collection($this->whenLoaded('publications')),
            'username' => $this->username,
        ];
    }
}
