<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdf_edits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pdf_id')->constrained('pdfs')->cascadeOnDelete();
            $table->longText('editor_json')->nullable();
            $table->timestamp('autosaved_at')->nullable();
            $table->timestamps();

            $table->index('pdf_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdf_edits');
    }
};
