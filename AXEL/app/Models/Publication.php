<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_project_id',
        'publication_type',
        'title',
        'subject',
        'publication_date',
        'link',
        'indexed_in',
        'journal_level',
        'journal_name',
        'volume',
        'issue',
        'pages',
        'issn',
        'doi',
        'article_link',
        'conference_name',
        'conference_date',
        'organizer',
        'isbn',
        'proceeding_link',
        'publisher',
        'total_pages',
        'book_title',
        'chapter_title',
        'chapter_number',
        'chapter_pages',
        'book_type',
        'related_subject',
        'indexed',
    ];

    // Relasi ke ResearchProject
    public function approvals()
    {
        return $this->hasMany(Approval::class, 'publication_id', 'id');
    }

    public function bookChapter()
    {
        return $this->hasMany(BookChapter::class, 'publication_id', 'id');
    }

    public function journal()
    {
        return $this->hasMany(Journal::class, 'publication_id', 'id');
    }

    public function proceeding()
    {
        return $this->hasMany(Proceeding::class, 'publication_id', 'id');
    }
}
