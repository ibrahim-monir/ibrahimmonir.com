<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BqCourse extends Model
{
    protected $table = 'bq_courses';

    protected $fillable = [
        'teacher_id', 'slug', 'title_bn', 'title_en', 'subtitle', 'description',
        'category', 'level', 'price', 'old_price', 'duration_label',
        'total_hours_label', 'features', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(BqTeacher::class, 'teacher_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(BqLesson::class, 'course_id')
            ->orderBy('sort_order')->orderBy('id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(BqEnrollment::class, 'course_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** @return string[] */
    public function featureList(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) $this->features)
        )));
    }
}
