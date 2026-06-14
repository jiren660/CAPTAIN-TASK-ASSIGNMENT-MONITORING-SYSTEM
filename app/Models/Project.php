<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;

class Project extends Model
{
    use HasHashid;

    protected $fillable = ['space_id', 'name', 'description', 'status'];

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function openTasks()
    {
        return $this->hasMany(Task::class)->whereNull('parent_task_id')
                    ->whereNotIn('status', ['Done', 'Cancelled']);
    }
}
