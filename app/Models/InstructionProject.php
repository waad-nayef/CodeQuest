<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructionProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'instruction',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
