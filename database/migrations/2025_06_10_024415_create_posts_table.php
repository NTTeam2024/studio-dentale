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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('post_title');
            $table->string('post_url')->unique()->index();
            $table->string('post_type');
            $table->string('post_heading')->nullable();
            $table->text('post_subheading')->nullable();
            $table->text('overview')->nullable();
            $table->unsignedBigInteger('parent_post')->nullable();
            $table->unsignedBigInteger('template')->nullable();
            $table->string('feature_image')->nullable();
            $table->unsignedBigInteger('category')->nullable();
            $table->boolean('is_menu')->default(false);
            $table->integer('priority')->default(0);
            $table->unsignedBigInteger('upload_by')->nullable();
            $table->unsignedBigInteger('edit_by')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('parent_post')->references('id')->on('posts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
