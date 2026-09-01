<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use daacreators\CreatorsTicketing\Models\Ticket;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Models\Department;
use App\Models\User;

class LatestTicketsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected ?string $pollingInterval = '5s';

    public function getTableHeading(): ?string
    {
        $role = auth()->user()?->role ?? 'user';
        return $role === 'user' ? 'Laporan Pengaduan Terbaru Saya' : 'Laporan & Pengaduan Terbaru Masuk';
    }

    public function table(Table $table): Table
    {
        $user = auth()->user();
        $isUser = $user?->role === 'user';

        $query = Ticket::query()->latest()->limit(10);
        if ($isUser && $user) {
            $query->where('user_id', $user->id);
        }

        return $table
            ->query($query)
            ->columns([
                TextColumn::make('ticket_uid')
                    ->label('No. Tiket')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),

                TextColumn::make('department.name')
                    ->label('Bagian Tujuan')
                    ->badge()
                    ->color('info'),

                TextColumn::make('unit_pelapor')
                    ->label('Unit / Ruangan')
                    ->getStateUsing(fn (Ticket $record) => $record->custom_fields['Unit'] ?? '-'),

                TextColumn::make('pelapor')
                    ->label('Nama Pelapor')
                    ->getStateUsing(fn (Ticket $record) => $record->custom_fields['nama_pelapor'] ?? ($record->requester?->name ?? '-')),

                TextColumn::make('status.name')
                    ->label('Status')
                    ->formatStateUsing(fn ($record) => 
                        $record->status?->name ? 
                            "<span style='
                                display: inline-flex;
                                align-items: center;
                                background-color: {$record->status->color}15;
                                color: {$record->status->color};
                                padding: 0.25rem 0.75rem;
                                border-radius: 9999px;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border: 1px solid {$record->status->color};
                                white-space: nowrap;
                            '>{$record->status->name}</span>" 
                        : '-'
                    )
                    ->html(),

                TextColumn::make('assignee.name')
                    ->label('Teknisi Bertugas')
                    ->default('Belum Ditugaskan')
                    ->badge()
                    ->color(fn ($state) => $state === 'Belum Ditugaskan' ? 'gray' : 'success'),

                TextColumn::make('created_at')
                    ->label('Waktu Lapor')
                    ->since()
                    ->sortable(),
            ])
            ->actions([
                Action::make('view')
                    ->label('Buka')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->url(fn (Ticket $record): string => url('/admin/tickets/' . $record->id)),

                Action::make('inputActionProof')
                    ->label('Input Bukti Tindakan')
                    ->icon('heroicon-o-camera')
                    ->color('success')
                    ->button()
                    ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'agent']))
                    ->modalHeading('Input Bukti & Catatan Tindakan Perbaikan')
                    ->modalDescription('Catat tindakan yang telah dilakukan teknisi dan upload foto bukti penyelesaian pekerjaan.')
                    ->form([
                        Select::make('ticket_status_id')
                            ->label('Update Status Tiket')
                            ->options(TicketStatus::all()->pluck('name', 'id'))
                            ->default(fn (Ticket $record) => $record->ticket_status_id)
                            ->required(),

                        Textarea::make('action_notes')
                            ->label('Catatan Solusi / Tindakan yang Dilakukan')
                            ->placeholder('Contoh: Kabel LAN diganti baru, koneksi internet normal kembali. Atau: AC telah dicuci dan freon diisi, suhu dingin stabil.')
                            ->required()
                            ->rows(3),

                        FileUpload::make('action_photos')
                            ->label('Foto Bukti Tindakan (Opsional)')
                            ->image()
                            ->multiple()
                            ->directory('ticket-action-proofs')
                            ->helperText('Upload foto kondisi fisik perangkat/ruangan setelah dilakukan perbaikan.'),
                    ])
                    ->action(function (Ticket $record, array $data) {
                        $oldStatus = $record->status?->name;
                        $newStatus = TicketStatus::find($data['ticket_status_id']);
                        $record->update(['ticket_status_id' => $data['ticket_status_id']]);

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

                        $record->replies()->create([
                            'content' => $replyContent,
                            'user_id' => auth()->id(),
                            'is_internal_note' => false,
                        ]);

                        $record->activities()->create([
                            'user_id' => auth()->id(),
                            'description' => 'Bukti & catatan tindakan perbaikan diinput oleh ' . (auth()->user()?->name ?? 'Petugas'),
                            'old_value' => $oldStatus,
                            'new_value' => $newStatus?->name,
                        ]);

                        $record->touch('last_activity_at');

                        Notification::make()
                            ->title('Bukti Tindakan Berhasil Disimpan')
                            ->body('Status tiket dan catatan tindakan telah diperbarui.')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
