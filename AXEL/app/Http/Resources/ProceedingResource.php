<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProceedingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'publication_id' => new PublicationResource($this->whenLoaded('publication')),
            'presenter_name' => $this->presenter_name,
            'paper_title' => $this->paper_title,
            'conference_name' => $this->conference_name,
            'conference_date' => $this->conference_date,
            'conference_location' => $this->conference_location,
            'proceeding_category' => $this->proceeding_category,
            'created_at' => $this->created_at,
        ];
    }
}
