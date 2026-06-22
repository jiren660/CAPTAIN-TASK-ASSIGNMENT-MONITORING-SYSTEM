<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;

class Project extends Model
{
    use HasHashid;

    protected $fillable = ['workspace_id', 'space_id', 'name', 'description', 'status', 'created_by'];

    // space_id is nullable — projects can exist without a space

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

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
