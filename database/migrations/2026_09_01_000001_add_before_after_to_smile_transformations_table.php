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
            $table->string('before_image')->nullable()->after('post_id');
            $table->string('after_image')->nullable()->after('before_image');
            $table->string('image')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('smile_transformations', function (Blueprint $table) {
            $table->dropColumn(['before_image', 'after_image']);
        });
    }
};
