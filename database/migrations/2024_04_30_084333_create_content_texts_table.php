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
        Schema::create('content_texts', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('content_text_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('content_text_id');
            $table->string('language');
            $table->string('name');
            $table->text('text')->nullable();
            $table->timestamps();

            $table->unique(['language', 'content_text_id']);
            $table->foreign('content_text_id')
                ->references('id')
                ->on('content_texts')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_text_translations');
        Schema::dropIfExists('content_texts');
    }
};
