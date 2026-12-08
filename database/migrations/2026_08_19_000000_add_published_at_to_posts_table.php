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
        Schema::table('posts', function (Blueprint $table) {
            // The actual publish date from the source (WordPress for
            // imported content, or set manually for hand-authored pages) —
            // distinct from created_at/updated_at, which just track when the
            // local database row itself was written/touched and would show
            // "today" for every WP-imported post otherwise.
            $table->timestamp('published_at')->nullable()->after('overview');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
    }
};
