<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('resource_type')->default('original_download')->index();
            $table->string('cover')->nullable();
            $table->string('file_format', 64)->nullable();
            $table->string('supported_platform')->nullable();
            $table->string('compatible_software')->nullable();
            $table->string('license_type')->nullable();
            $table->boolean('commercial_use')->default(true);
            $table->boolean('modification_allowed')->default(true);
            $table->boolean('redistribution_allowed')->default(false);
            $table->string('resource_source')->nullable();
            $table->string('download_url')->nullable();
            $table->string('external_url')->nullable();
            $table->string('official_source')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->boolean('is_free')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->string('status')->default('published')->index();
            $table->timestamp('published_at')->nullable();
            $table->date('last_verified_date')->nullable();
            $table->unsignedBigInteger('download_count')->default(0);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'status']);
            $table->index(['is_featured', 'status']);
        });

        Schema::create('resource_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained('resources')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->string('format', 32)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('resource_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained('resources')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->longText('toc')->nullable();
            $table->string('cover')->nullable();
            $table->string('status')->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'status', 'published_at']);
        });

        Schema::create('article_tags', function (Blueprint $table) {
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->primary(['article_id', 'tag_id']);
        });

        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_category_id')->nullable()->constrained('tool_categories')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('kind', 32)->default('creator')->index(); // ai | creator
            $table->string('logo')->nullable();
            $table->string('official_url')->nullable();
            $table->string('affiliate_url')->nullable();
            $table->string('affiliate_network')->nullable();
            $table->string('affiliate_status')->default('none'); // none | approved
            $table->text('affiliate_disclosure')->nullable();
            $table->text('description')->nullable();
            $table->text('features')->nullable();
            $table->text('free_plan')->nullable();
            $table->text('paid_plan')->nullable();
            $table->text('pricing')->nullable();
            $table->text('pros')->nullable();
            $table->text('cons')->nullable();
            $table->text('best_for')->nullable();
            $table->text('alternatives')->nullable();
            $table->string('supported_platforms')->nullable();
            $table->date('last_verified_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published')->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });

        Schema::create('tool_comparisons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->json('tool_ids')->nullable();
            $table->json('dimensions')->nullable();
            $table->json('results')->nullable();
            $table->text('sources')->nullable();
            $table->date('last_verified_date')->nullable();
            $table->string('status')->default('published');
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        foreach (['tool_comparisons','tools','article_tags','articles','resource_images','resource_files','resources','tool_categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
