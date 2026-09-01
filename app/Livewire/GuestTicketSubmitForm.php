<?php

namespace App\Livewire;

use daacreators\CreatorsTicketing\Http\Livewire\TicketSubmitForm;
use daacreators\CreatorsTicketing\Models\Ticket;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Models\Department;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use App\Models\User;
use Illuminate\Support\Str;

class GuestTicketSubmitForm extends TicketSubmitForm
{
    public $check_ticket_uid;
    public $checkedTicket = null;

    public function mount()
    {
        $this->departments = Department::public()->get();
        if (auth()->check()) {
            $this->loadUserTickets();
        }
    }

    public function checkTicket()
    {
        $this->validate([
            'check_ticket_uid' => 'required|string|exists:ct_tickets,ticket_uid',
        ], [
            'check_ticket_uid.required' => 'Silakan masukkan nomor tiket terlebih dahulu.',
            'check_ticket_uid.exists' => 'Nomor tiket tidak ditemukan dalam sistem. Mohon periksa kembali nomor tiket Anda.',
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
        ], [
            'department_id.required' => 'Silakan pilih Bagian / Unit tujuan pelaporan.',
            'department_id.exists' => 'Bagian / Unit yang dipilih tidak valid.',
        ]);

        foreach ($this->form_fields as $field) {
            if ($field['is_required']) {
                $this->validate([
                    "custom_fields.{$field['name']}" => 'required',
                ], [
                    "custom_fields.{$field['name']}.required" => "Kolom {$field['label']} wajib diisi.",
                ]);
            }
        }

        $defaultStatus = TicketStatus::where('is_default_for_new', true)->first();

        // Format Cerdas RS: TKT-[dmy (6 digit)]-[UNIT]
        $dateStr = now()->format('dmy'); // 6 digit: ddmmyy (contoh: 010926)
        
        // Ambil nama unit/ruangan dari custom fields
        $unitRaw = $this->custom_fields['Unit'] ?? $this->custom_fields['ruangan'] ?? $this->custom_fields['unit_ruangan'] ?? '';
        $unitClean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::slug($unitRaw, '')));

        if (empty($unitClean)) {
            $dept = Department::find($this->department_id);
            $unitClean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::slug($dept?->name ?? 'RS', '')));
        }

        // Batasi panjang unit agar tetap ringkas (maks 10 karakter)
        $unitClean = substr($unitClean, 0, 10);
        if (empty($unitClean)) {
            $unitClean = 'RS';
        }

        $baseUid = "TKT-{$dateStr}-{$unitClean}";
        $ticketUid = $baseUid;
        $counter = 2;
        while (Ticket::where('ticket_uid', $ticketUid)->exists()) {
            $suffix = str_pad($counter, 2, '0', STR_PAD_LEFT);
            $ticketUid = "{$baseUid}-{$suffix}";
            $counter++;
        }

        $ticket = Ticket::create([
            'ticket_uid' => $ticketUid,
            'department_id' => $this->department_id,
            'custom_fields' => $this->custom_fields,
            'user_id' => auth()->id() ?? null,
            'ticket_status_id' => $defaultStatus?->id,
            'last_activity_at' => now(),
        ]);

        // Send Real-Time Database Notification to all Admin & Agent users
        try {
            $recipients = User::whereIn('role', ['admin', 'agent'])->get();
            if ($recipients->isEmpty()) {
                $recipients = User::all();
            }

            $unitName = $ticket->custom_fields['Unit'] ?? 'Unit Rumah Sakit';
            $pelaporName = $ticket->custom_fields['nama_pelapor'] ?? 'Staf RS';
            $deptName = $ticket->department?->name ?? 'Layanan RS';

            foreach ($recipients as $recipient) {
                Notification::make()
                    ->title("🚨 Laporan Baru: #{$ticket->ticket_uid}")
                    ->body("Pelapor: {$pelaporName} ({$unitName}) | Tujuan: {$deptName}")
                    ->icon('heroicon-o-bell-alert')
                    ->iconColor('danger')
                    ->actions([
                        Action::make('view')
                            ->label('Buka Tiket')
                            ->url(url('/admin/tickets/' . $ticket->id))
                            ->button()
                            ->markAsRead(),
                    ])
                    ->sendToDatabase($recipient);
            }
        } catch (\Exception $e) {
            \Log::error('Failed sending ticket notification: ' . $e->getMessage());
        }

        session()->flash('success', 'Laporan / Permohonan berhasil dikirim! Nomor Tiket Anda adalah #' . $ticket->ticket_uid . '. Mohon simpan nomor tiket ini untuk memantau status penanganan oleh petugas.');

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
