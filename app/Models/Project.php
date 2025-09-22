<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public function company() {
    return $this->belongsTo(Company::class);
}

public function users() {
    return $this->belongsToMany(User::class, 'project_users');
}

public function backlogs() {
    return $this->hasMany(Backlog::class);
}

public function changelogs() {
    return $this->hasMany(Changelog::class);
}

}
