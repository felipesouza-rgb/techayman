<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Company;

class CompanyComponent extends Component
{
    public $companies, $name, $companyId;
    public $isEdit = false;

    public function mount() {
        $this->companies = Company::all();
    }

    public function resetInput() {
        $this->name = '';
        $this->companyId = null;
        $this->isEdit = false;
    }

    public function store() {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        Company::create(['name' => $this->name]);

        $this->resetInput();
        $this->companies = Company::all();
        session()->flash('message', 'Empresa criada com sucesso!');
    }

    public function edit($id) {
        $company = Company::findOrFail($id);
        $this->companyId = $company->id;
        $this->name = $company->name;
        $this->isEdit = true;
    }

    public function update() {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        $company = Company::findOrFail($this->companyId);
        $company->update(['name' => $this->name]);

        $this->resetInput();
        $this->companies = Company::all();
        session()->flash('message', 'Empresa atualizada com sucesso!');
    }

    public function delete($id) {
        Company::findOrFail($id)->delete();
        $this->companies = Company::all();
        session()->flash('message', 'Empresa deletada com sucesso!');
    }

    public function render() {
        return view('livewire.company-component');
    }
}
