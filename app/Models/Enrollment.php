<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'xp_earned',
        'completed_topics',
        'completed_projects',
        'last_topic_id',
        'last_project_id',
        'is_completed',
        'progress_percentage',
        'completed_at',
    ];

    protected $casts = [
        'xp_earned' => 'integer',
        'completed_topics' => 'integer',
        'completed_projects' => 'integer',
        'is_completed' => 'boolean',
        'progress_percentage' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lastTopic()
    {
        return $this->belongsTo(Topic::class, 'last_topic_id');
    }


    public function lastProject()
    {
        return $this->belongsTo(Project::class, 'last_project_id');
    }
}
