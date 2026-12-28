<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('project_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->string('area_sqft')->nullable();
            $table->string('style_tag')->nullable();
            $table->string('completion_time')->nullable();
            $table->text('brief')->nullable();
            $table->json('materials_json')->nullable();
            $table->unsignedBigInteger('cover_image_id')->nullable();
            $table->json('gallery_json')->nullable();
            $table->unsignedBigInteger('before_image_id')->nullable();
            $table->unsignedBigInteger('after_image_id')->nullable();
            $table->string('whatsapp_template')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
