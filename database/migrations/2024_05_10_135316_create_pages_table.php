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
        Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('url');
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            Schema::create('page_translations', function (Blueprint $table) {
                $table->id();
                $table->string('language');
                $table->unsignedBigInteger('page_id');
                $table->string('meta_title')->nullable();
                $table->string('meta_description')->nullable();
                $table->string('name')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();

                $table->unique(['language', 'page_id']);
                $table->foreign('page_id')
                    ->references('id')
                    ->on('pages')
                    ->onDelete('cascade');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_translations');
        Schema::dropIfExists('pages');
    }
};
