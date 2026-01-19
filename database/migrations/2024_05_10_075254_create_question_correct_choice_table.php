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
        Schema::create('question_correct_choices', function (Blueprint $table) {
            $table->id();
            $table->boolean('check_needed')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('question_correct_choice_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_correct_choice_id');
            $table->string('language');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['language', 'question_correct_choice_id'], 'language_choice_unique');
            $table->foreign('question_correct_choice_id', 'question_c_choice_transl_question_c_choice_id_foreign')
                ->references('id')
                ->on('question_correct_choices')
                ->onDelete('cascade');
        });

        Schema::create('question_correct_choice_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_correct_choice_id');
            $table->integer('sort')->default(0);
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->foreign('question_correct_choice_id', 'question_c_c_v_transl_question_c_c_id_foreign')
                ->references('id')
                ->on('question_correct_choices')
                ->onDelete('cascade');
        });

        Schema::create('question_correct_choice_variant_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_correct_choice_variant_id');
            $table->string('language');
            $table->string('name');
            $table->timestamps();

            $table->unique(['language', 'question_correct_choice_variant_id'], 'language_variant_unique');
            $table->foreign('question_correct_choice_variant_id', 'question_c_c_variant_transl_v_foreign')
                ->references('id')
                ->on('question_correct_choice_variants')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_correct_choice_variant_translations');
        Schema::dropIfExists('question_correct_choice_variants');
        Schema::dropIfExists('question_correct_choice_translations');
        Schema::dropIfExists('question_correct_choices');
    }
};
