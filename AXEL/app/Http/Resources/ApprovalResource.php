<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApprovalResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'publication_id' => new PublicationResource($this->whenLoaded('publication')),
            'approval_status' => $this->approval_status,
            'approved_at' => $this->approved_at,
            'approval_notes' => $this->approval_notes,
            'created_at' => $this->created_at,
        ];
    }
}
