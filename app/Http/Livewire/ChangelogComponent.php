<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Changelog;
use App\Models\Project;
use App\Models\User;
use App\Models\Backlog;

class ChangelogComponent extends Component
{
    public $changelogs, $projects, $users, $backlogs;
    public $changelogId, $project_id, $deploy_date, $user_id, $version, $status, $backlog_id;
    public $isEdit = false;

    public function mount() {
        $this->changelogs = Changelog::with('project', 'user', 'backlog')->get();
        $this->projects = Project::all();
        $this->users = User::all();
        $this->backlogs = Backlog::all();
    }

    public function resetInput() {
        $this->changelogId = null;
        $this->project_id = '';
        $this->deploy_date = '';
        $this->user_id = '';
        $this->version = '';
        $this->status = 'deploy pending';
        $this->backlog_id = '';
        $this->isEdit = false;
    }

    public function store() {
        $this->validate([
            'project_id' => 'required|exists:projects,id',
            'deploy_date' => 'required|date',
            'user_id' => 'required|exists:users,id',
            'version' => 'required|string|max:20',
            'status' => 'required|in:deploy pending,deployed,rollback',
            'backlog_id' => 'nullable|exists:backlogs,id',
        ]);

        Changelog::create([
            'project_id' => $this->project_id,
            'deploy_date' => $this->deploy_date,
            'user_id' => $this->user_id,
            'version' => $this->version,
            'status' => $this->status,
            'backlog_id' => $this->backlog_id,
        ]);

        $this->resetInput();
        $this->changelogs = Changelog::with('project', 'user', 'backlog')->get();
        session()->flash('message', 'Changelog criado!');
    }

    public function edit($id) {
        $changelog = Changelog::findOrFail($id);
        $this->changelogId = $changelog->id;
        $this->project_id = $changelog->project_id;
        $this->deploy_date = $changelog->deploy_date;
        $this->user_id = $changelog->user_id;
        $this->version = $changelog->version;
        $this->status = $changelog->status;
        $this->backlog_id = $changelog->backlog_id;
        $this->isEdit = true;
    }

    public function update() {
        $this->validate([
            'project_id' => 'required|exists:projects,id',
            'deploy_date' => 'required|date',
            'user_id' => 'required|exists:users,id',
            'version' => 'required|string|max:20',
            'status' => 'required|in:deploy pending,deployed,rollback',
            'backlog_id' => 'nullable|exists:backlogs,id',
        ]);

        $changelog = Changelog::findOrFail($this->changelogId);
        $changelog->update([
            'project_id' => $this->project_id,
            'deploy_date' => $this->deploy_date,
            'user_id' => $this->user_id,
            'version' => $this->version,
            'status' => $this->status,
            'backlog_id' => $this->backlog_id,
        ]);

        $this->resetInput();
        $this->changelogs = Changelog::with('project', 'user', 'backlog')->get();
        session()->flash('message', 'Changelog atualizado!');
    }

    public function delete($id) {
        Changelog::findOrFail($id)->delete();
        $this->changelogs = Changelog::with('project', 'user', 'backlog')->get();
        session()->flash('message', 'Changelog deletado!');
    }

    public function render() {
        return view('livewire.changelog-component');
    }
}
