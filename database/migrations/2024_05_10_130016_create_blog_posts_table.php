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
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('blog_category_id')->nullable();
            $table->string('url');
            $table->unsignedBigInteger('sort')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('blog_category_id')->references('id')->on('blog_categories');
        });

        Schema::create('blog_post_translations', function (Blueprint $table) {
            $table->id();
            $table->string('language');
            $table->unsignedBigInteger('blog_post_id');
            $table->string('name')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['language', 'blog_post_id']);
            $table->foreign('blog_post_id')
                ->references('id')
                ->on('blog_posts')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_post_translations');
        Schema::dropIfExists('blog_posts');
    }
};
