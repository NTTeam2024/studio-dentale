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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id')->nullable()->comment('Optional treatment post linkage');
            $table->enum('type', ['text', 'video'])->default('text');
            $table->string('patient_name');
            $table->string('patient_location')->nullable();
            $table->string('treatment_name')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('content')->nullable()->comment('For text reviews');
            $table->string('video_url')->nullable()->comment('YouTube / Shorts URL');
            $table->string('youtube_id')->nullable()->comment('Extracted YouTube ID for embeds');
            $table->string('avatar')->nullable()->comment('Patient photo / thumbnail');
            $table->integer('priority')->default(0);
            $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Draft/Inactive');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('post_id')->references('id')->on('posts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
