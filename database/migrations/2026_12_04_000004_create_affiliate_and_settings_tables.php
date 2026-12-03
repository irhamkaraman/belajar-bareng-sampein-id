<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_links', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('platform', 30)->default('shopee')->index();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('button_text', 80)->default('Cek Sekarang');
            $table->text('web_url');
            $table->text('android_url')->nullable();
            $table->text('ios_url')->nullable();
            $table->integer('priority')->default(0)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('max_display')->nullable();
            $table->unsignedBigInteger('display_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'priority', 'sort_order'], 'affiliate_links_selection_idx');
        });

        Schema::create('affiliate_link_targets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('affiliate_link_id')->constrained('affiliate_links')->cascadeOnDelete();
            $table->foreignId('level_id')->nullable()->constrained('levels')->cascadeOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('grades')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['affiliate_link_id', 'level_id', 'grade_id', 'subject_id'], 'affiliate_targets_lookup_idx');
        });

        Schema::create('affiliate_clicks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('affiliate_link_id')->constrained('affiliate_links')->cascadeOnDelete();
            $table->foreignId('attempt_id')->nullable()->constrained('attempts')->nullOnDelete();
            $table->string('device', 20)->default('desktop');
            $table->string('platform_os', 20)->default('other');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('referrer')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['affiliate_link_id', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string');
            $table->string('group', 50)->default('general');
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('affiliate_clicks');
        Schema::dropIfExists('affiliate_link_targets');
        Schema::dropIfExists('affiliate_links');
    }
};
