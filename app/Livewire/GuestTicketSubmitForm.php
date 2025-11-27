<?php

namespace App\Livewire;

use daacreators\CreatorsTicketing\Http\Livewire\TicketSubmitForm;
use daacreators\CreatorsTicketing\Models\Ticket;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Models\Department;

class GuestTicketSubmitForm extends TicketSubmitForm
{
    public $check_ticket_uid;
    public $checkedTicket = null;

    public function mount()
    {
        $this->departments = Department::public()->get();
        // Skip loading user tickets for guests
        if (auth()->check()) {
            $this->loadUserTickets();
        }
    }

    public function checkTicket()
    {
        $this->validate([
            'check_ticket_uid' => 'required|string|exists:ct_tickets,ticket_uid',
        ]);

        $this->checkedTicket = Ticket::where('ticket_uid', $this->check_ticket_uid)
            ->with(['department', 'status', 'publicReplies.user'])
            ->first();
            
        $this->showForm = false;
    }

    public function backToForm()
    {
        $this->checkedTicket = null;
        $this->showForm = true;
        $this->check_ticket_uid = '';
    }

    public function submit()
    {
        if (auth()->check()) {
            $maxTickets = config('creators-ticketing.max_open_tickets_per_user');
                
            if ($maxTickets && $maxTickets > 0) {
                $openTicketsCount = Ticket::where('user_id', auth()->id())
                    ->whereHas('status', function($query) {
                        $query->where('is_closing_status', false);
                    })
                    ->count();
                
                if ($openTicketsCount >= $maxTickets) {
                    session()->flash('error', config('creators-ticketing.ticket_limit_message'));
                    return;
                }
            }
        }

        $departmentTable = config('creators-ticketing.table_prefix') . 'departments';

        $this->validate([
            'department_id' => "required|exists:{$departmentTable},id",
        ]);

        foreach ($this->form_fields as $field) {
            if ($field['is_required']) {
                $this->validate([
                    "custom_fields.{$field['name']}" => 'required',
                ], [
                    "custom_fields.{$field['name']}.required" => "The {$field['label']} field is required.",
                ]);
            }
        }

        $defaultStatus = TicketStatus::where('is_default_for_new', true)->first();

        $ticket = Ticket::create([
            'department_id' => $this->department_id,
            'custom_fields' => $this->custom_fields,
            'user_id' => auth()->id() ?? null,
            'ticket_status_id' => $defaultStatus?->id,
            'last_activity_at' => now(),
        ]);

        session()->flash('success', 'Ticket submitted successfully! Your Ticket ID is: ' . $ticket->ticket_uid . '. Please save this ID to check your ticket status.');

        $this->reset(['department_id', 'custom_fields', 'form_fields']);
        
        // Auto-show the created ticket
        $this->check_ticket_uid = $ticket->ticket_uid;
        $this->checkTicket();
    }

    public function render()
    {
        return view('livewire.guest-ticket-submit-form');
    }
}
