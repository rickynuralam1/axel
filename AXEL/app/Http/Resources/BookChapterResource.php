<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookChapterResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'publication_id' => new PublicationResource($this->whenLoaded('publication')),
            'book_title' => $this->book_title,
            'chapter_title' => $this->chapter_title,
            'isbn' => $this->isbn,
            'publisher' => $this->publisher,
            'book_type' => $this->book_type,
            'created_at' => $this->created_at,
        ];
    }
}
