<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;

class WorkspaceJoinRequest extends Model
{
    use HasHashid;

    protected $fillable = ['workspace_id', 'user_id', 'status', 'message'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
