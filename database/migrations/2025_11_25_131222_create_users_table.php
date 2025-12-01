<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // إنشاء جدول users مع الأعمدة المطلوبة فقط
        Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('username');
    $table->string('password');
    $table->string('titre_formation');
    $table->string('contenu_formation'); // سيكون اسم ملف الـ PDF

    $table->timestamps(); // ← هذا يضيف created_at و updated_at
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف جدول users عند التراجع
        Schema::dropIfExists('users');
    }
};
