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
        Schema::create('question_entry_texts', function (Blueprint $table) {
                $table->id();
                $table->boolean('check_needed')->default(false);
                $table->integer('sort')->default(0);
                $table->timestamps();
            });

            Schema::create('question_entry_text_translations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('question_entry_text_id');
                $table->string('language');
                $table->string('name');
                $table->text('description')->nullable();
                $table->timestamps();

                $table->unique(['language', 'question_entry_text_id'], 'language_text_entry_unique');
                $table->foreign('question_entry_text_id')
                    ->references('id')
                    ->on('question_entry_texts')
                    ->onDelete('cascade');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_entry_text_translations');
        Schema::dropIfExists('question_entry_texts');
    }
};
