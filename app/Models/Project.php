<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'difficulty',
        'xp_points',
        'estimated_hours',
        'order',
    ];

    protected $casts = [
        'xp_points' => 'integer',
        'estimated_hours' => 'integer',
        'order' => 'integer',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function resources()
    {
        return $this->hasMany(ProjectResource::class);
    }

    public function submissions()
    {
        return $this->hasMany(ProjectSubmission::class);
    }

    public function instructions()
    {
        return $this->hasMany(InstructionProject::class);
    }

    public function enrollmentsAsLastProject()
    {
        return $this->hasMany(Enrollment::class, 'last_project_id');
    }

    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'completed_projects');
    }
}
