<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Models\Company;
use App\Models\User;

class ProjectComponent extends Component
{
    public $projects, $companies, $users;
    public $projectId, $name, $description, $stakeholder_name, $company_id;
    public $selectedUsers = [];
    public $isEdit = false;

    public function mount() {
        $this->projects = Project::with('company', 'users')->get();
        $this->companies = Company::all();
        $this->users = User::all();
    }

    public function resetInput() {
        $this->projectId = null;
        $this->name = '';
        $this->description = '';
        $this->stakeholder_name = '';
        $this->company_id = '';
        $this->selectedUsers = [];
        $this->isEdit = false;
    }

    public function store() {
        $this->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
        ]);

        $project = Project::create([
            'name' => $this->name,
            'description' => $this->description,
            'stakeholder_name' => $this->stakeholder_name,
            'company_id' => $this->company_id,
        ]);

        // Associar usuários ao projeto
        $project->users()->sync($this->selectedUsers);

        $this->resetInput();
        $this->projects = Project::with('company', 'users')->get();
        session()->flash('message', 'Projeto criado com sucesso!');
    }

    public function edit($id) {
        $project = Project::findOrFail($id);
        $this->projectId = $project->id;
        $this->name = $project->name;
        $this->description = $project->description;
        $this->stakeholder_name = $project->stakeholder_name;
        $this->company_id = $project->company_id;
        $this->selectedUsers = $project->users->pluck('id')->toArray();
        $this->isEdit = true;
    }

    public function update() {
        $this->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
        ]);

        $project = Project::findOrFail($this->projectId);
        $project->update([
            'name' => $this->name,
            'description' => $this->description,
            'stakeholder_name' => $this->stakeholder_name,
            'company_id' => $this->company_id,
        ]);

        $project->users()->sync($this->selectedUsers);

        $this->resetInput();
        $this->projects = Project::with('company', 'users')->get();
        session()->flash('message', 'Projeto atualizado com sucesso!');
    }

    public function delete($id) {
        Project::findOrFail($id)->delete();
        $this->projects = Project::with('company', 'users')->get();
        session()->flash('message', 'Projeto deletado com sucesso!');
    }

    public function render() {
        return view('livewire.project-component');
    }
}
