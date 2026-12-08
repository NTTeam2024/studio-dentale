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
        Schema::table('smile_transformations', function (Blueprint $table) {
            $table->unsignedBigInteger('post_id')->nullable()->change();
            $table->string('category_name')->nullable()->after('post_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('smile_transformations', function (Blueprint $table) {
            $table->dropColumn('category_name');
        });
    }
};
