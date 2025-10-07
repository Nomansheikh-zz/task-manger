<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'priority',
        'project_id',
    ];
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    protected static function booted()
    {
        static::creating(function ($task) {
            if (!$task->priority) {
                $maxPriority = static::where('project_id', $task->project_id)->max('priority');
                $task->priority = $maxPriority ? $maxPriority + 1 : 1;
            }
        });
    }
}
