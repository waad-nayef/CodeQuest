<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'module_id',
        'title',
        'content',
        'xp_points',
        'order',
    ];

    protected $casts = [
        'xp_points' => 'integer',
        'order' => 'integer',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class)->orderBy('order');
    }

    public function enrollmentsAsLastTopic()
    {
        return $this->hasMany(Enrollment::class, 'last_topic_id');
    }

    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'completed_topics');
    }
}
