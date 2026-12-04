<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('affiliate_links', function (Blueprint $table): void {
            $table->string('meta_image_url', 1000)->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('affiliate_links', function (Blueprint $table): void {
            $table->dropColumn('meta_image_url');
        });
    }
};
