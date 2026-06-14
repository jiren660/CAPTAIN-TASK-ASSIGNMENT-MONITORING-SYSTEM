<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;

    protected $fillable = ['workspace_id', 'name', 'color_hex'];

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_tags');
    }
}
