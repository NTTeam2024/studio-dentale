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
        if (Schema::hasTable('post_details') && !Schema::hasColumn('post_details', 'custom_schema')) {
            Schema::table('post_details', function (Blueprint $table) {
                $table->longText('custom_schema')->nullable()->after('meta_keywords');
            });
        }

        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'custom_schema')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->longText('custom_schema')->nullable()->after('meta_keywords');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('post_details') && Schema::hasColumn('post_details', 'custom_schema')) {
            Schema::table('post_details', function (Blueprint $table) {
                $table->dropColumn('custom_schema');
            });
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'custom_schema')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('custom_schema');
            });
        }
    }
};
