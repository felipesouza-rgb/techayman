<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'project_id', 'stakeholder_user_id', 'reminder_date'];

    // Um reminder pertence a um projeto
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Um reminder pertence a um usuário responsável (stakeholder)
    public function stakeholder_user()
    {
        return $this->belongsTo(User::class, 'stakeholder_user_id');
    }
}
