<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubmissionTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'task_id',
        'answer',
        'score',
    ];

    protected $casts = [
        'score' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
