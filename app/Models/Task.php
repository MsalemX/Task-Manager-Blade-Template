<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * نموذج Task (مهمة)
     *
     * الوصف (بالعربية):
     * هذا النموذج يمثل مهمة وظيفية مرتبطة بمستخدم واحد (`user_id`).
     * الحقول الرئيسية:
     * - `title`: عنوان المهمة
     * - `description`: وصف اختياري للمهمة
     * - `status`: حالة المهمة (مثال: pending, in_progress, completed)
     * - `due_date`: موعد الاستحقاق
     * - `user_id`: معرف المستخدم المالك للمهمة
     */

    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
        'user_id',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * Get the user that owns the task.
     */
    public function user()
    {
        // علاقة: المهمة تنتمي إلى مستخدم واحد (العلاقة المعروفة بـ belongsTo)
        return $this->belongsTo(User::class);
    }
}
