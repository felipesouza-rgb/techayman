<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backlog extends Model
{
    public function project() {
    return $this->belongsTo(Project::class);
}

public function assignedTo() {
    return $this->belongsTo(User::class, 'assigned_to');
}

public function changelog() {
    return $this->hasOne(Changelog::class);
}

}
