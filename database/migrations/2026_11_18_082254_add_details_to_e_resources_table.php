
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('e_resources', function (Blueprint $table) {
            $table->text('available_content')->nullable();
            $table->text('how_to_access')->nullable();
            $table->text('how_to_search')->nullable();
            $table->text('access_requirements')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('e_resources', function (Blueprint $table) {
            $table->dropColumn([
                'available_content',
                'how_to_access',
                'how_to_search',
                'access_requirements',
            ]);
        });
    }
};
