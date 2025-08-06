<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Tabel Users
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('email', 100)->unique();
                $table->string('password');
                $table->string('phone', 20)->unique()->nullable();
                $table->string('role', 50)->default('dosen');
                $table->string('nidn', 20)->unique()->nullable();
                $table->string('nik', 20)->unique()->nullable();
                $table->string('academic_position', 50)->nullable();
                $table->string('study_program', 100)->nullable();
                $table->string('university', 100);
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Research Projects
        if (!Schema::hasTable('research_projects')) {
            Schema::create('research_projects', function (Blueprint $table) {
                $table->id();
                $table->text('project_title');
                $table->date('research_start_date');
                $table->date('research_end_date');
                $table->decimal('funding_amount', 15, 2)->nullable();
                $table->string('spkp_number', 50)->unique()->nullable();
                $table->date('agreement_start_date')->nullable();
                $table->date('agreement_end_date')->nullable();
                $table->string('semester', 20);
                $table->string('academic_year', 10);
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Research Team
        if (!Schema::hasTable('research_team')) {
            Schema::create('research_team', function (Blueprint $table) {
                $table->id();
                $table->foreignId('research_project_id')->constrained('research_projects')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('researcher_type', 20);
                $table->string('position', 50);
                $table->string('study_program', 100)->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('nik', 20)->nullable();
                $table->string('nidn', 20)->nullable();
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Publications
        if (!Schema::hasTable('publications')) {
            Schema::create('publications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('research_project_id')->constrained('research_projects')->onDelete('cascade');
                $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
                $table->string('publication_type', 20);
                $table->text('title');
                $table->string('subject', 100);
                $table->date('publication_date');
                $table->text('link')->nullable();
                $table->string('indexed_in', 50)->nullable();
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Journals
        if (!Schema::hasTable('journals')) {
            Schema::create('journals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('publication_id')->constrained('publications')->onDelete('cascade');
                $table->string('journal_name', 255);
                $table->string('issn', 20)->nullable();
                $table->string('eissn', 20)->nullable();
                $table->string('volume', 50)->nullable();
                $table->string('issue', 50)->nullable();
                $table->string('sinta_category', 20)->nullable();
                $table->string('international_category', 50)->nullable();
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Proceedings
        if (!Schema::hasTable('proceedings')) {
            Schema::create('proceedings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('publication_id')->constrained('publications')->onDelete('cascade');
                $table->string('presenter_name', 255);
                $table->text('paper_title');
                $table->string('conference_name', 255);
                $table->date('conference_date');
                $table->string('conference_location', 255);
                $table->string('proceeding_category', 50);
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Book Chapters
        if (!Schema::hasTable('book_chapters')) {
            Schema::create('book_chapters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('publication_id')->constrained('publications')->onDelete('cascade');
                $table->text('book_title');
                $table->text('chapter_title');
                $table->string('isbn', 20);
                $table->string('publisher', 255);
                $table->string('book_type', 50);
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }

        // Tabel Approvals
        if (!Schema::hasTable('approvals')) {
            Schema::create('approvals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('publication_id')->constrained('publications')->onDelete('cascade');
                $table->string('approval_status', 20)->default('Pending');
                $table->foreignId('approved_by')->nullable()->constrained('users');
                $table->timestamp('approved_at')->nullable();
                $table->text('approval_notes')->nullable();
                $table->timestamps();  // Menambahkan created_at dan updated_at
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('book_chapters');
        Schema::dropIfExists('proceedings');
        Schema::dropIfExists('journals');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('research_team');
        Schema::dropIfExists('research_projects');
        Schema::dropIfExists('users');
    }
};
