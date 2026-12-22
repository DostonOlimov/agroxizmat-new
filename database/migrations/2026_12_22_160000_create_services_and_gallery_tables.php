<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('content')->nullable();
            $table->json('price_note')->nullable();
            // Ariza, shartnoma va guvohnomalar; me'yoriy hujjatlar bo'limiga esa faqat havola beriladi.
            $table->foreignId('document_section_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('norms_section_id')->nullable()->constrained('document_sections')->nullOnDelete();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Narx barcha tillar uchun bitta: eski saytda tillar orasida farq qilib qolgan edi.
        Schema::create('service_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->json('heading')->nullable();
            $table->json('name');
            $table->json('unit')->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('currency', 3)->default('UZS');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('url');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
        Schema::dropIfExists('albums');
        Schema::dropIfExists('service_prices');
        Schema::dropIfExists('services');
    }
};
