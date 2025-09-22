<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Backlog;
use App\Models\Project;
use App\Models\User;

class BacklogComponent extends Component
{
    public $backlogs, $projects, $users;
    public $backlogId, $task_name, $description, $type, $status, $assigned_to, $priority;
    public $project_id;
    public $isEdit = false;

    public function mount() {
        $this->backlogs = Backlog::with('project', 'assignedTo')->get();
        $this->projects = Project::all();
        $this->users = User::all();
    }

    public function resetInput() {
        $this->backlogId = null;
        $this->task_name = '';
        $this->description = '';
        $this->type = '';
        $this->status = 'pending';
        $this->assigned_to = '';
        $this->priority = 'medium';
        $this->project_id = '';
        $this->isEdit = false;
    }

    public function store() {
        $this->validate([
            'task_name' => 'required|string|max:255',
            'type' => 'required|in:feature,bugfix,new screen',
            'status' => 'required|in:pending,in progress,done',
            'priority' => 'required|in:low,medium,high',
            'project_id' => 'required|exists:projects,id',
        ]);

        Backlog::create([
            'task_name' => $this->task_name,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'assigned_to' => $this->assigned_to,
            'priority' => $this->priority,
            'project_id' => $this->project_id,
        ]);

        $this->resetInput();
        $this->backlogs = Backlog::with('project', 'assignedTo')->get();
        session()->flash('message', 'Task do backlog criada!');
    }

    public function edit($id) {
        $backlog = Backlog::findOrFail($id);
        $this->backlogId = $backlog->id;
        $this->task_name = $backlog->task_name;
        $this->description = $backlog->description;
        $this->type = $backlog->type;
        $this->status = $backlog->status;
        $this->assigned_to = $backlog->assigned_to;
        $this->priority = $backlog->priority;
        $this->project_id = $backlog->project_id;
        $this->isEdit = true;
    }

    public function update() {
        $this->validate([
            'task_name' => 'required|string|max:255',
            'type' => 'required|in:feature,bugfix,new screen',
            'status' => 'required|in:pending,in progress,done',
            'priority' => 'required|in:low,medium,high',
            'project_id' => 'required|exists:projects,id',
        ]);

        $backlog = Backlog::findOrFail($this->backlogId);
        $backlog->update([
            'task_name' => $this->task_name,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'assigned_to' => $this->assigned_to,
            'priority' => $this->priority,
            'project_id' => $this->project_id,
        ]);

        $this->resetInput();
        $this->backlogs = Backlog::with('project', 'assignedTo')->get();
        session()->flash('message', 'Task do backlog atualizada!');
    }

    public function delete($id) {
        Backlog::findOrFail($id)->delete();
        $this->backlogs = Backlog::with('project', 'assignedTo')->get();
        session()->flash('message', 'Task do backlog deletada!');
    }

    public function render() {
        return view('livewire.backlog-component');
    }
}
