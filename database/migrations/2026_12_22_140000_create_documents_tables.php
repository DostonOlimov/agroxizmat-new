<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_sections', function (Blueprint $table) {
            $table->id();
            $table->string('group', 20);
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('description')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_section_id')->constrained()->restrictOnDelete();
            $table->json('title');
            $table->json('description')->nullable();
            // lex.uz da har bir tilning manzili alohida.
            $table->json('url')->nullable();
            $table->date('issued_on')->nullable();
            // Tender va vakansiyalar uchun: shu kundan keyin arxivga o'tadi.
            $table->date('closes_on')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_sections');
    }
};
