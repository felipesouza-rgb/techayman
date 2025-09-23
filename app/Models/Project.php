<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'company_id'];

    // Um projeto pertence a uma empresa
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Um projeto pode ter vários backlogs
    public function backlogs()
    {
        return $this->hasMany(Backlog::class);
    }

    // Um projeto pode ter vários changelogs
    public function changelogs()
    {
        return $this->hasMany(Changelog::class);
    }
}
