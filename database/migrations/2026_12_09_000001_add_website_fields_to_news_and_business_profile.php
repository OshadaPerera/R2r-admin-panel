<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('category')->nullable()->after('content');
            $table->boolean('featured')->default(false)->after('category');
        });

        // Existing rows get a placeholder slug; editing the title does not change it.
        DB::table('news')->whereNull('slug')->eachById(fn ($row) => DB::table('news')
            ->where('id', $row->id)->update(['slug' => 'news-'.$row->id]));

        Schema::table('business_profile', function (Blueprint $table) {
            $table->string('tiktok_url')->nullable()->after('instagram_url');
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_branch_code')->nullable();
            $table->json('donation_instructions')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'category', 'featured']);
        });

        Schema::table('business_profile', function (Blueprint $table) {
            $table->dropColumn(['tiktok_url', 'bank_name', 'account_name', 'account_number', 'bank_branch', 'bank_branch_code', 'donation_instructions']);
        });
    }
};
