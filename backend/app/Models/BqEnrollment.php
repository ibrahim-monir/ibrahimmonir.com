<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BqEnrollment extends Model
{
    public const STATUSES = ['pending', 'active', 'completed', 'cancelled'];

    protected $table = 'bq_enrollments';

    protected $fillable = [
        'user_id', 'course_id', 'student_name', 'phone', 'email',
        'guardian_name', 'age', 'address', 'schedule', 'status', 'amount',
    ];

    protected $casts = [
        'age' => 'integer',
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(BqCourse::class, 'course_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(BqPayment::class, 'enrollment_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
