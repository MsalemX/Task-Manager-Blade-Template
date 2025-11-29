<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | هجرة إنشاء جدول `tasks`
 | الوصف: هذا الميجريشن ينشئ جدول المهام ويتضمن الحقول:
 | - id: المفتاح الابتدائي
 | - user_id: مفتاح أجنبي لمعرف المستخدم المالك (constrained، cascade on delete)
 | - title: عنوان المهمة
 | - description: وصف نصي اختياري
 | - status: حالة المهمة (enum: pending, in_progress, completed)
 | - due_date: تاريخ الاستحقاق
 | - timestamps: created_at و updated_at
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed']);
            $table->date('due_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
