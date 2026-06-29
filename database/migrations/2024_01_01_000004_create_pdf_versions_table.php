<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdf_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pdf_id')->constrained('pdfs')->cascadeOnDelete();
            $table->unsignedSmallInteger('version_number')->default(1);
            $table->string('storage_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('download_token', 64)->unique()->index();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamps();

            $table->index(['pdf_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdf_versions');
    }
};
