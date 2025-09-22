<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reminder;

class ProjectReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reminder;

    /**
     * Create a new message instance.
     */
    public function __construct(Reminder $reminder)
    {
        $this->reminder = $reminder;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Lembrete de Projeto - TechHub')
                    ->markdown('emails.reminder')
                    ->with([
                        'projectName' => $this->reminder->project->name,
                        'stakeholder' => $this->reminder->stakeholder_user->name,
                        'deployDate' => $this->reminder->project->changelogs()->latest()->first()->deploy_date ?? 'Não definido',
                    ]);
    }
}
