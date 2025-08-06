<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PublicationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'research_project_id' => $this->research_project_id,
            'publication_type' => $this->publication_type,
            'title' => $this->title,
            'subject' => $this->subject,
            'publication_date' => $this->publication_date,
            'link' => $this->link,
            'indexed_in' => $this->indexed_in,
            'journal_level' => $this->journal_level,
            'journal_name' => $this->journal_name,
            'volume' => $this->volume,
            'issue' => $this->issue,
            'pages' => $this->pages,
            'issn' => $this->issn,
            'doi' => $this->doi,
            'article_link' => $this->article_link,
            'conference_name' => $this->conference_name,
            'conference_date' => $this->conference_date,
            'organizer' => $this->organizer,
            'isbn' => $this->isbn,
            'proceeding_link' => $this->proceeding_link,
            'publisher' => $this->publisher,
            'total_pages' => $this->total_pages,
            'book_title' => $this->book_title,
            'chapter_title' => $this->chapter_title,
            'chapter_number' => $this->chapter_number,
            'chapter_pages' => $this->chapter_pages,
            'book_type' => $this->book_type,
            'related_subject' => $this->related_subject,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'indexed' => $this->indexed,
        ];
    }
}
