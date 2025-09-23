<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Project;

class ProjectComponent extends Component
{
    public $name, $company_id, $projects;
    public $companies; // para dropdown de empresas

    // Inicializa os dados
    public function mount() {
        $this->projects = Project::all();
        $this->companies = \App\Models\Company::all();
    }

    // Cria novo projeto
    public function createProject() {
        $this->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
        ]);

        Project::create([
            'name' => $this->name,
            'company_id' => $this->company_id,
        ]);

        $this->name = '';
        $this->company_id = '';
        $this->projects = Project::all();
    }

    // Deleta projeto
    public function deleteProject($id) {
        Project::find($id)->delete();
        $this->projects = Project::all();
    }

    public function render()
    {
        return view('livewire.project-component');
    }
}
