<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;

class Space extends Model
{
    use HasHashid;

    public $timestamps = false;

    protected $fillable = ['workspace_id', 'name', 'description', 'created_by', 'logo'];

    protected $dates = ['created_at'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'space_members')
                    ->withPivot('role', 'added_at');
    }

    public function admins()
    {
        return $this->belongsToMany(User::class, 'space_members')
                    ->wherePivot('role', 'space_admin')
                    ->withPivot('role', 'added_at');
    }

    public function projects()
    {
        return $this->hasMany(\App\Models\Project::class);
    }
}
