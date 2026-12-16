
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_entries', function (Blueprint $table) {
            $table->id();

            // Knowledge information
            $table->string('title', 255);
            $table->string('category', 100);
            $table->longText('content')->nullable();
            $table->text('keywords')->nullable();

            // Knowledge source
            $table->enum('source_type', [
                'manual',
                'website',
                'file'
            ])->default('manual');

            $table->string('source_name', 255)->nullable();
            $table->text('source_url')->nullable();

            // Related document
            $table->foreignId('document_id')
                ->nullable()
                ->constrained('documents')
                ->restrictOnDelete();

            // Publishing status
            $table->enum('status', [
                'draft',
                'published'
            ])->default('draft');

            // Administrator information
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Knowledge review
            $table->timestamp('last_reviewed_at')->nullable();
            $table->date('next_review_date')->nullable();

            $table->timestamps();

            // Database indexes
            $table->index('category');
            $table->index('source_type');
            $table->index('status');
            $table->index('next_review_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_entries');
    }
};
