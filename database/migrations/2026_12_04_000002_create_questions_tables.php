<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exam_set_id')->constrained('exam_sets')->cascadeOnDelete();
            $table->enum('type', ['multiple_choice', 'essay'])->default('multiple_choice');
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('points')->default(1);
            $table->longText('explanation')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();

            $table->index(['exam_set_id', 'sort_order']);
        });

        Schema::create('question_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('label', 5);
            $table->text('body');
            $table->string('image_path')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'sort_order']);
        });

        Schema::create('essay_answer_keys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->unique()->constrained('questions')->cascadeOnDelete();
            $table->text('model_answer');
            $table->json('keywords');
            $table->decimal('min_keyword_ratio', 4, 2)->default(0.50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('essay_answer_keys');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
    }
};
