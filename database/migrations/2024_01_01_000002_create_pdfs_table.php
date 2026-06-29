<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdfs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('pdf_sessions')->cascadeOnDelete();
            $table->string('original_name');
            $table->string('stored_name')->unique();
            $table->unsignedBigInteger('file_size');
            $table->string('mime_type', 100)->default('application/pdf');
            $table->unsignedSmallInteger('page_count')->default(0);
            $table->string('storage_path');
            $table->string('checksum', 64)->nullable()->index();
            $table->timestamps();

            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdfs');
    }
};
