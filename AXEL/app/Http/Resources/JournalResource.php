<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JournalResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'publication_id' => new PublicationResource($this->whenLoaded('publication')),
            'journal_name' => $this->journal_name,
            'issn' => $this->issn,
            'eissn' => $this->eissn,
            'volume' => $this->volume,
            'issue' => $this->issue,
            'sinta_category' => $this->sinta_category,
            'international_category' => $this->international_category,
            'created_at' => $this->created_at,
        ];
    }
}
