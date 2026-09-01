<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Facades\Filament;
use Filament\Actions\ActionGroup;
use Illuminate\Support\Facades\DB;
use Filament\Support\Enums\TextSize;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Group;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Form as SchemaForm;
use daacreators\CreatorsTicketing\Models\Department;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Enums\TicketPriority;
use Filament\Schemas\Components\Actions as SchemaActions;
use daacreators\CreatorsTicketing\Http\Livewire\TicketTimeline;
use daacreators\CreatorsTicketing\Http\Livewire\TicketChatMessages;
use App\Filament\Resources\Tickets\TicketResource;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;
    
    public ?array $replyData = [];

    public function mount(int | string $record): void
    {
        parent::mount($record);

        // Authorization check: If regular user, can only view their own ticket
        $currentUser = Filament::auth()->user();
        if ($currentUser && $currentUser->role === 'user' && $this->record->user_id !== $currentUser->id) {
            abort(403, 'Anda tidak memiliki akses ke tiket ini.');
        }

        $this->replyData = [
            'content' => '',
            'is_internal_note' => false,
        ];
    }

    public function getTitle(): string
    {
        return 'Penanganan Tiket #' . $this->record->ticket_uid;
    }

    public function changeStatus($statusId): void
    {
        $role = Filament::auth()->user()?->role ?? 'user';
        if (!in_array($role, ['admin', 'agent'])) {
            Notification::make()->title('Akses Ditolak')->danger()->send();
            return;
        }

        $oldStatus = $this->record->status?->name;
        $this->record->update(['ticket_status_id' => $statusId]);
        $newStatus = TicketStatus::find($statusId)?->name;
        
        $this->record->activities()->create([
            'user_id' => Filament::auth()->id(),
            'description' => 'Status tiket diubah',
            'old_value' => $oldStatus,
            'new_value' => $newStatus,
        ]);
        
        Notification::make()->title('Status tiket berhasil diubah menjadi: ' . $newStatus)->success()->send();
        $this->dispatch('$refresh');
    }

    public function changePriority($priority): void
    {
        $role = Filament::auth()->user()?->role ?? 'user';
        if (!in_array($role, ['admin', 'agent'])) {
            Notification::make()->title('Akses Ditolak')->danger()->send();
            return;
        }

        $oldPriority = $this->record->priority;
        $this->record->update(['priority' => $priority]);
        
        $this->record->activities()->create([
            'user_id' => Filament::auth()->id(),
            'description' => 'Prioritas tiket diubah',
            'old_value' => is_object($oldPriority) ? $oldPriority->name : $oldPriority,
            'new_value' => $priority,
        ]);
        
        Notification::make()->title('Prioritas tiket berhasil diperbarui')->success()->send();
        $this->dispatch('$refresh');
    }

    public function assignTicket($assigneeId): void
    {
        $role = Filament::auth()->user()?->role ?? 'user';
        if (!in_array($role, ['admin', 'agent'])) {
            Notification::make()->title('Akses Ditolak')->danger()->send();
            return;
        }

        $this->record->update(['assignee_id' => $assigneeId]);
        $assigneeName = User::find($assigneeId)?->name;
        
        $this->record->activities()->create([
            'user_id' => Filament::auth()->id(),
            'description' => 'Tiket didelegasikan ke teknisi',
            'new_value' => $assigneeName,
        ]);
        
        Notification::make()->title('Tiket berhasil didelegasikan ke: ' . $assigneeName)->success()->send();
        $this->dispatch('$refresh');
    }

    public function submitReply(): void
    {
        $data = $this->replyData ?? [];
        
        if (empty($data['content'] ?? '')) {
            Notification::make()->title('Pesan tanggapan tidak boleh kosong')->danger()->send();
            return;
        }

        $isStaff = in_array(Filament::auth()->user()?->role ?? 'user', ['admin', 'agent']);
        $isInternal = $isStaff && ($data['is_internal_note'] ?? false);

        $content = is_array($data['content']) ? json_encode($data['content']) : $data['content'];

        $this->record->replies()->create([
            'content' => $content,
            'user_id' => Filament::auth()->id(),
            'is_internal_note' => $isInternal,
        ]);

        $this->record->activities()->create([
            'user_id' => Filament::auth()->id(),
            'description' => $isInternal ? 'Catatan internal teknisi ditambahkan' : 'Balasan dikirim',
            'new_value' => substr(strip_tags($content), 0, 100) . '...',
        ]);

        $this->record->touch('last_activity_at');

        $this->replyData = [
            'content' => '',
            'is_internal_note' => false,
        ];

        $this->dispatch('$refresh');
        $this->dispatch('activity-added');
        Notification::make()->title('Tanggapan berhasil dikirim')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        $isStaff = in_array(Filament::auth()->user()?->role ?? 'user', ['admin', 'agent']);

        if (!$isStaff) {
            return [];
        }

        $statusActions = [];
        foreach (TicketStatus::all() as $status) {
            $statusActions[] = Action::make('status_' . $status->id)
                ->label($status->name)
                ->action(fn() => $this->changeStatus($status->id));
        }

        $priorityActions = [
            Action::make('priority_low')->label('Rendah (Low)')->action(fn() => $this->changePriority('low')),
            Action::make('priority_medium')->label('Sedang (Medium)')->action(fn() => $this->changePriority('medium')),
            Action::make('priority_high')->label('Tinggi (High)')->action(fn() => $this->changePriority('high')),
            Action::make('priority_urgent')->label('Darurat (Urgent)')->action(fn() => $this->changePriority('urgent')),
        ];

        return [
            Action::make('inputActionProof')
                ->label('📸 Input Bukti & Catatan Tindakan')
                ->icon('heroicon-o-camera')
                ->color('success')
                ->button()
                ->modalHeading('Input Bukti & Catatan Tindakan Perbaikan')
                ->modalDescription('Catat tindakan yang telah diselesaikan teknisi dan unggah foto kondisi fisik perbaikan.')
                ->form([
                    Select::make('ticket_status_id')
                        ->label('Update Status Tiket')
                        ->options(TicketStatus::all()->pluck('name', 'id'))
                        ->default(fn () => $this->record->ticket_status_id)
                        ->required(),

                    Textarea::make('action_notes')
                        ->label('Catatan Tindakan / Solusi Teknis')
                        ->placeholder('Jelaskan tindakan yang telah dilakukan (contoh: Kabel LAN telah diganti baru, koneksi stabil. Atau: AC telah dicuci dan filter diganti).')
                        ->required()
                        ->rows(3),

                    FileUpload::make('action_photos')
                        ->label('Foto Bukti Tindakan (Opsional)')
                        ->image()
                        ->multiple()
                        ->directory('ticket-action-proofs')
                        ->helperText('Unggah foto kondisi alat/ruangan setelah dilakukan perbaikan.'),
                ])
                ->action(function (array $data) {
                    $oldStatus = $this->record->status?->name;
                    $newStatus = TicketStatus::find($data['ticket_status_id']);
                    $this->record->update(['ticket_status_id' => $data['ticket_status_id']]);

                    $photosHtml = '';
                    if (!empty($data['action_photos'])) {
                        $photosHtml .= '<div style="margin-top: 10px; display: flex; gap: 8px; flex-wrap: wrap;">';
                        foreach ((array) $data['action_photos'] as $photoPath) {
                            $url = asset('storage/' . $photoPath);
                            $photosHtml .= '<img src="' . $url . '" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #e5e7eb; object-fit: cover;" />';
                        }
                        $photosHtml .= '</div>';
                    }

                    $replyContent = '<p><strong>[Tindakan Petugas / Teknisi]:</strong> ' . e($data['action_notes']) . '</p>' . $photosHtml;

                    $this->record->replies()->create([
                        'content' => $replyContent,
                        'user_id' => auth()->id(),
                        'is_internal_note' => false,
                    ]);

                    $this->record->activities()->create([
                        'user_id' => auth()->id(),
                        'description' => 'Bukti & catatan tindakan perbaikan diinput oleh ' . (auth()->user()?->name ?? 'Petugas'),
                        'old_value' => $oldStatus,
                        'new_value' => $newStatus?->name,
                    ]);

                    $this->record->touch('last_activity_at');

                    Notification::make()
                        ->title('Bukti Tindakan Berhasil Disimpan')
                        ->body('Status tiket dan catatan tindakan telah diperbarui.')
                        ->success()
                        ->send();

                    $this->dispatch('$refresh');
                }),

            ActionGroup::make($statusActions)
                ->label('Ubah Status')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->button(),
            
            ActionGroup::make($priorityActions)
                ->label('Ubah Prioritas')
                ->icon('heroicon-o-flag')
                ->color('gray')
                ->button(),
            
            Action::make('assignTicket')
                ->label('Tugaskan Teknisi')
                ->icon('heroicon-o-user-plus')
                ->color('gray')
                ->button()
                ->form([
                    Select::make('assignee_id')
                        ->label('Pilih Petugas / Teknisi')
                        ->options(User::whereIn('role', ['admin', 'agent'])->pluck('name', 'id'))
                        ->default(fn () => $this->record->assignee_id)
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->assignTicket($data['assignee_id']);
                }),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        $isStaff = in_array(Filament::auth()->user()?->role ?? 'user', ['admin', 'agent']);

        return $schema
            ->schema([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Detail Tiket & Percakapan')
                            ->icon('heroicon-o-ticket')
                            ->schema([
                                Group::make()
                                    ->schema([
                                        Section::make('Rincian Formulir Laporan dari Unit')
                                            ->icon('heroicon-o-clipboard-document-list')
                                            ->schema(function () {
                                                $customFields = $this->record->custom_fields ?? [];
                                                $entries = [];
                                                $fieldLabels = [
                                                    'nama_pelapor' => 'Nama Pelapor / Petugas',
                                                    'no_wa' => 'Nomor WhatsApp / Kontak',
                                                    'Unit' => 'Unit / Ruangan / Kamar',
                                                    'topic_masalah' => 'Kategori Kendala IT',
                                                    'deskripsi_masalah' => 'Deskripsi Kendala IT',
                                                    'kategori_ipsrs' => 'Kategori Kerusakan Sarana Gedung',
                                                    'deskripsi_kerusakan' => 'Rincian Kerusakan Sarana',
                                                    'nama_alat_medis' => 'Nama / Merk Alat Medis',
                                                    'deskripsi_kendala_medis' => 'Gejala Kerusakan Alat Medis',
                                                    'kategori_umum' => 'Jenis Permohonan Layanan Umum',
                                                    'deskripsi_permohonan' => 'Rincian Kebutuhan / Permohonan',
                                                    'lampiran' => 'Lampiran Foto Pelapor',
                                                ];

                                                foreach ($customFields as $key => $val) {
                                                    $label = $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key));
                                                    $display = is_array($val) ? implode(', ', $val) : (string) $val;

                                                    if ($key === 'lampiran' && !empty($val)) {
                                                        $entries[] = TextEntry::make("cf_{$key}")
                                                            ->label($label)
                                                            ->default('<a href="' . asset('storage/' . (is_array($val) ? $val[0] : $val)) . '" target="_blank" style="color: #6366f1; text-decoration: underline; font-weight: bold;">Lihat Foto Lampiran Pelapor ↗</a>')
                                                            ->html();
                                                    } else {
                                                        $entries[] = TextEntry::make("cf_{$key}")
                                                            ->label($label)
                                                            ->default($display ?: '-');
                                                    }
                                                }

                                                return $entries ?: [
                                                    TextEntry::make('no_fields')->label('')->default('Tidak ada data formulir tambahan.'),
                                                ];
                                            })
                                            ->columns(2),

                                        Section::make('Komunikasi & Percakapan dengan Pelapor')
                                            ->icon('heroicon-o-chat-bubble-left-right')
                                            ->schema([
                                                Livewire::make(TicketChatMessages::class, ['ticket' => $this->record, 'canViewInternalNotes' => $isStaff])
                                                    ->key(fn() => 'chat-' . $this->record->id),

                                                SchemaForm::make([
                                                    RichEditor::make('content')
                                                        ->label($isStaff ? 'Kirim Balasan / Catatan ke Pelapor' : 'Kirim Balasan / Pertanyaan Tambahan')
                                                        ->required()
                                                        ->columnSpanFull()
                                                        ->placeholder('Tuliskan balasan, instruksi, atau konfirmasi penanganan...'),
                                                ])
                                                ->statePath('replyData')
                                                ->livewireSubmitHandler('submitReply')
                                                ->footer([
                                                    SchemaActions::make(array_filter([
                                                        $isStaff ? Toggle::make('is_internal_note')
                                                            ->label('Catatan Internal (Hanya terlihat oleh sesama petugas/teknisi)')
                                                            ->inline(true)
                                                            ->default(false) : null,
                                                        Action::make('submitReply')
                                                            ->submit('submitReply')
                                                            ->label('Kirim Tanggapan')
                                                            ->color('success'),
                                                    ])),
                                                ]),
                                            ]),
                                    ])
                                    ->columnSpan(['lg' => 2]),

                                Group::make()
                                    ->schema([
                                        Section::make('Status & Informasi Tiket')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                TextEntry::make('ticket_uid')
                                                    ->label('Nomor Tiket')
                                                    ->copyable()
                                                    ->weight('bold')
                                                    ->color('primary')
                                                    ->icon('heroicon-o-hashtag'),

                                                TextEntry::make('department.name')
                                                    ->label('Bagian Tujuan')
                                                    ->badge()
                                                    ->color('info')
                                                    ->icon('heroicon-o-building-office-2'),

                                                TextEntry::make('status.name')
                                                    ->label('Status Saat Ini')
                                                    ->formatStateUsing(fn ($record) => 
                                                        $record->status?->name ? 
                                                            "<span style='
                                                                display: inline-flex;
                                                                align-items: center;
                                                                background-color: {$record->status->color}20;
                                                                color: {$record->status->color};
                                                                padding: 0.3rem 0.8rem;
                                                                border-radius: 9999px;
                                                                font-size: 0.8rem;
                                                                font-weight: bold;
                                                                border: 1.5px solid {$record->status->color};
                                                            '>{$record->status->name}</span>" 
                                                        : '-'
                                                    )
                                                    ->html(),

                                                TextEntry::make('assignee.name')
                                                    ->label('Teknisi Bertugas')
                                                    ->default('Belum Ditugaskan')
                                                    ->badge()
                                                    ->color(fn ($state) => $state === 'Belum Ditugaskan' ? 'gray' : 'success')
                                                    ->icon('heroicon-o-user'),

                                                TextEntry::make('created_at')
                                                    ->label('Waktu Lapor')
                                                    ->dateTime('d M Y, H:i')
                                                    ->icon('heroicon-o-clock'),

                                                TextEntry::make('last_activity_at')
                                                    ->label('Aktivitas Terakhir')
                                                    ->since()
                                                    ->icon('heroicon-o-arrow-path'),
                                            ])
                                            ->compact(),

                                        Section::make('Riwayat Singkat')
                                            ->icon('heroicon-o-clock')
                                            ->schema([
                                                Livewire::make(TicketTimeline::class, ['ticket' => $this->record])
                                                    ->key(fn() => 'timeline-preview-' . $this->record->id),
                                            ])
                                            ->collapsible(),
                                    ])
                                    ->columnSpan(['lg' => 1]),
                            ])
                            ->columns(3),

                        Tab::make('Riwayat Lengkap Timeline')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Section::make('Log Aktivitas & Jejak Tindakan')
                                    ->schema([
                                        Livewire::make(TicketTimeline::class, ['ticket' => $this->record])
                                            ->key(fn() => 'timeline-full-' . $this->record->id),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->persistTab()
                    ->activeTab(1),
            ]);
    }
}
