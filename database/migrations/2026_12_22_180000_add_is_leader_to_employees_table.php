<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Markaz xodimlari uchun: "Rahbariyat" yoki "Boshqarma va bo'limlar" sahifasi.
            $table->boolean('is_leader')->default(true)->after('branch_id');
        });
    }

    public function down(): void
    {
        Schema::table('employees', fn (Blueprint $table) => $table->dropColumn('is_leader'));
    }
};
