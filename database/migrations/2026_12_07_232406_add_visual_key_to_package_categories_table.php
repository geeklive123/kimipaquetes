<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('package_categories', function (Blueprint $table) {
            $table->string('visual_key', 40)->nullable();
            $table->unique(['company_id', 'visual_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('package_categories', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'visual_key']);
            $table->dropColumn('visual_key');
        });
    }
};
