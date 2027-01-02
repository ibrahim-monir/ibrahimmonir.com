<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BqLesson extends Model
{
    protected $table = 'bq_lessons';

    protected $fillable = [
        'course_id', 'title', 'description', 'video_url',
        'duration_min', 'is_free', 'sort_order',
    ];

    protected $casts = [
        'duration_min' => 'integer',
        'is_free' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(BqCourse::class, 'course_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(BqLessonProgress::class, 'lesson_id');
    }
}
