<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            // File information
            $table->string('original_name', 255);
            $table->string('file_path', 500);
            $table->string('file_type', 20);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');

            // Document processing
            $table->longText('extracted_text')->nullable();

            $table->enum('processing_status', [
                'pending',
                'processing',
                'completed',
                'failed'
            ])->default('pending');

            $table->text('error_message')->nullable();

            // Uploaded by administrator
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
