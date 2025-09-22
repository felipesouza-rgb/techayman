<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Reminder;
use App\Models\Project;
use App\Models\User;
use App\Jobs\SendReminderEmail;

class ReminderComponent extends Component
{
    public $reminders, $projects, $users;
    public $reminderId, $project_id, $stakeholder_user_id, $notification_date;
    public $isEdit = false;

    public function mount() {
        $this->reminders = Reminder::with('project', 'stakeholder_user')->get();
        $this->projects = Project::all();
        $this->users = User::all();
    }

    public function resetInput() {
        $this->reminderId = null;
        $this->project_id = '';
        $this->stakeholder_user_id = '';
        $this->notification_date = '';
        $this->isEdit = false;
    }

    public function store() {
        $this->validate([
            'project_id' => 'required|exists:projects,id',
            'stakeholder_user_id' => 'required|exists:users,id',
            'notification_date' => 'required|date',
        ]);

        $reminder = Reminder::create([
            'project_id' => $this->project_id,
            'stakeholder_user_id' => $this->stakeholder_user_id,
            'notification_date' => $this->notification_date,
        ]);

        // Dispara email via job
        dispatch(new SendReminderEmail($reminder));

        $this->resetInput();
        $this->reminders = Reminder::with('project', 'stakeholder_user')->get();
        session()->flash('message', 'Reminder criado e email enviado!');
    }

    public function edit($id) {
        $reminder = Reminder::findOrFail($id);
        $this->reminderId = $reminder->id;
        $this->project_id = $reminder->project_id;
        $this->stakeholder_user_id = $reminder->stakeholder_user_id;
        $this->notification_date = $reminder->notification_date;
        $this->isEdit = true;
    }

    public function update() {
        $this->validate([
            'project_id' => 'required|exists:projects,id',
            'stakeholder_user_id' => 'required|exists:users,id',
            'notification_date' => 'required|date',
        ]);

        $reminder = Reminder::findOrFail($this->reminderId);
        $reminder->update([
            'project_id' => $this->project_id,
            'stakeholder_user_id' => $this->stakeholder_user_id,
            'notification_date' => $this->notification_date,
        ]);

        $this->resetInput();
        $this->reminders = Reminder::with('project', 'stakeholder_user')->get();
        session()->flash('message', 'Reminder atualizado!');
    }

    public function delete($id) {
        Reminder::findOrFail($id)->delete();
        $this->reminders = Reminder::with('project', 'stakeholder_user')->get();
        session()->flash('message', 'Reminder deletado!');
    }

    public function render() {
        return view('livewire.reminder-component');
    }
}
