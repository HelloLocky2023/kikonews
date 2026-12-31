<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('status')->default('subscribed')->index();
            $table->string('source')->nullable();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 180);
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 16)->default('UNREAD')->index();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('resource_download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->nullOnDelete();
            $table->foreignId('resource_file_id')->nullable()->constrained('resource_files')->nullOnDelete();
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('referer')->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::create('affiliate_click_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->nullable()->constrained('tools')->nullOnDelete();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->nullOnDelete();
            $table->string('source_page')->nullable();
            $table->string('target_url', 1000)->nullable();
            $table->string('affiliate_network')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::create('external_click_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->nullOnDelete();
            $table->string('source_page')->nullable();
            $table->string('target_url', 1000)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        foreach (['external_click_logs','affiliate_click_logs','resource_download_logs','contact_messages','newsletters'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
