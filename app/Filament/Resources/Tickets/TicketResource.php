<?php

namespace App\Filament\Resources\Tickets;

use BackedEnum;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Facades\Filament;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Radio;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Component;
use Filament\Infolists\Components\TextEntry;
use daacreators\CreatorsTicketing\Models\Form;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use daacreators\CreatorsTicketing\Models\Ticket;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Models\Department;
use daacreators\CreatorsTicketing\Enums\TicketPriority;
use Filament\Infolists\Components\Section as InfoSection;
use daacreators\CreatorsTicketing\Traits\HasTicketPermissions;
use App\Filament\Resources\Tickets\Pages;
use daacreators\CreatorsTicketing\Filament\Resources\Tickets\RelationManagers\InternalNotesRelationManager;

class TicketResource extends Resource
{
    use HasTicketPermissions;

    protected static ?string $model = Ticket::class;
    
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-ticket';

    public static function getNavigationGroup(): ?string
    {
        return 'Sistem Tiket Helpdesk';
    }

    public static function getNavigationLabel(): string
    {
        $role = auth()->user()?->role ?? 'user';
        return $role === 'user' ? 'Tiket Pengaduan Saya' : 'Daftar Tiket Pengaduan';
    }

    public static function getModelLabel(): string
    {
        return 'Tiket Pengaduan';
    }

    public static function getPluralModelLabel(): string
    {
        $role = auth()->user()?->role ?? 'user';
        return $role === 'user' ? 'Tiket Pengaduan Saya' : 'Daftar Tiket Pengaduan';
    }

    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        if (!$user) return null;

        $newStatusIds = TicketStatus::where('is_default_for_new', true)
            ->orWhere('name', 'like', '%baru%')
            ->orWhere('name', 'like', '%open%')
            ->pluck('id');

        if ($user->role === 'user') {
            $count = Ticket::where('user_id', $user->id)
                ->whereIn('ticket_status_id', $newStatusIds)
                ->count();
        } else {
            $count = Ticket::whereIn('ticket_status_id', $newStatusIds)->count();
        }

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check();
    }

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    public static function canCreate(): bool
    {
        return auth()->check();
    }

    public static function canEdit(Model $record): bool
    {
        $role = auth()->user()?->role ?? 'user';
        return in_array($role, ['admin', 'agent']);
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        $permissions = (new static)->getUserPermissions();
        $user = Filament::auth()->user();

        return $schema->schema([
            Group::make()->schema([
                Section::make('Rincian Tiket Pengaduan')
                    ->schema([
                        Select::make('department_id')
                            ->label('Bagian / Unit Layanan Tujuan')
                            ->relationship('department', 'name', function ($query) {
                                $query->where('is_active', true);
                            })
                            ->required()
                            ->visible(fn (?Model $record) => $record === null)
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('custom_fields', []);
                            }),
                        
                        Group::make()
                            ->schema(fn (Get $get, ?Model $record): array => static::getDynamicFormFields($record, $get('department_id'), $permissions, $user))
                            ->visible(fn (?Model $record, Get $get) => 
                                $record !== null || $get('department_id') !== null
                            )
                            ->columnSpanFull(),
                    ]),
            ])->columnSpan(2),
            
            Group::make()->schema([
                Section::make('Atribut Penanganan')
                    ->schema([
                        Select::make('assignee_id')
                            ->label('Teknisi Bertugas (Assignee)')
                            ->searchable()
                            ->options(User::whereIn('role', ['admin', 'agent'])->pluck('name', 'id'))
                            ->preload()
                            ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'agent'])),
                        
                        Select::make('ticket_status_id')
                            ->label('Status Penanganan')
                            ->relationship('status', 'name')
                            ->required()
                            ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'agent'])),
                        
                        Select::make('priority')
                            ->label('Prioritas Penanganan')
                            ->options([
                                'low' => 'Rendah (Low)',
                                'medium' => 'Sedang (Medium)',
                                'high' => 'Tinggi (High)',
                                'urgent' => 'Darurat (Urgent)',
                            ])
                            ->default('low')
                            ->required()
                            ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'agent'])),
                    ]),
            ])->columnSpan(1),
        ])->columns(3);
    }

    protected static function getDynamicFormFields(?Model $record, $departmentId, $permissions, $user): array
    {
        if (!$departmentId) {
            $departmentId = $record?->department_id;
        }

        if (!$departmentId) {
            return [];
        }

        $department = Department::find($departmentId);
        if (!$department) {
            return [];
        }

        $form = $department->forms()->with('fields')->first();
        if (!$form || !$form->fields->count()) {
            return [
                Placeholder::make('no_form')
                    ->label('')
                    ->content('Belum ada formulir dikonfigurasi untuk unit ini')
                    ->columnSpanFull(),
            ];
        }

        $fields = [];

        foreach ($form->fields as $field) {
            $fieldComponent = null;
            $fieldName = "custom_fields.{$field->name}";

            switch ($field->type) {
                case 'text':
                    $fieldComponent = TextInput::make($fieldName)
                        ->label($field->label)
                        ->required($field->is_required);
                    break;

                case 'textarea':
                    $fieldComponent = Textarea::make($fieldName)
                        ->label($field->label)
                        ->required($field->is_required)
                        ->rows(4)
                        ->columnSpanFull();
                    break;

                case 'rich_editor':
                    $fieldComponent = RichEditor::make($fieldName)
                        ->label($field->label)
                        ->required($field->is_required)
                        ->columnSpanFull();
                    break;

                case 'select':
                    $fieldComponent = Select::make($fieldName)
                        ->label($field->label)
                        ->options($field->options ?? [])
                        ->required($field->is_required);
                    break;

                case 'file':
                    $fieldComponent = FileUpload::make($fieldName)
                        ->label($field->label)
                        ->required($field->is_required)
                        ->columnSpanFull();
                    break;
            }

            if ($fieldComponent) {
                $fields[] = $fieldComponent;
            }
        }

        return $fields;
    }

    public static function table(Table $table): Table
    {
        $currentUser = auth()->user();
        $isUserRole = $currentUser?->role === 'user';

        return $table
            ->modifyQueryUsing(function (Builder $query) use ($isUserRole, $currentUser) {
                if ($isUserRole && $currentUser) {
                    $query->where('user_id', $currentUser->id);
                }
            })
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
                    ->color('info')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('unit_ruangan')
                    ->label('Unit / Ruangan')
                    ->getStateUsing(fn (Ticket $record) => $record->custom_fields['Unit'] ?? '-')
                    ->searchable(query: function ($query, string $search) {
                        return $query->whereRaw("JSON_EXTRACT(custom_fields, '$.*') LIKE ?", ["%{$search}%"]);
                    }),
                
                TextColumn::make('nama_pelapor')
                    ->label('Pelapor')
                    ->getStateUsing(fn (Ticket $record) => $record->custom_fields['nama_pelapor'] ?? ($record->requester?->name ?? '-')),
                
                TextColumn::make('assignee.name')
                    ->label('Teknisi Bertugas')
                    ->searchable()
                    ->sortable()
                    ->default('Belum Ditugaskan')
                    ->badge()
                    ->color(fn ($state) => $state === 'Belum Ditugaskan' ? 'gray' : 'success'),
                
                TextColumn::make('status.name')
                    ->label('Status')
                    ->formatStateUsing(fn ($record) => 
                        $record->status?->name ? 
                            "<span style='
                                display: inline-flex;
                                align-items: center;
                                background-color: {$record->status->color}15;
                                color: {$record->status->color};
                                padding: 0.3rem 0.8rem;
                                border-radius: 9999px;
                                font-size: 0.75rem;
                                font-weight: 600;
                                line-height: 1;
                                border: 1px solid {$record->status->color};
                                white-space: nowrap;
                            '>{$record->status->name}</span>" 
                        : '-'
                    )
                    ->html(),
                
                TextColumn::make('created_at')
                    ->label('Waktu Lapor')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                
                TextColumn::make('last_activity_at')
                    ->label('Aktivitas Terakhir')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label('Filter Bagian Tujuan')
                    ->relationship('department', 'name')
                    ->preload(),
                
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->relationship('status', 'name')
                    ->preload(),
            ])
            ->actions([
                ViewAction::make()->label('Buka'),
                
                Action::make('inputActionProof')
                    ->label('Input Bukti Tindakan')
                    ->icon('heroicon-o-camera')
                    ->color('success')
                    ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'agent']))
                    ->modalHeading('Input Bukti & Catatan Tindakan Perbaikan')
                    ->modalDescription('Catat tindakan perbaikan yang telah dilakukan dan unggah foto bukti pengerjaan.')
                    ->form([
                        Select::make('ticket_status_id')
                            ->label('Update Status Tiket')
                            ->options(TicketStatus::all()->pluck('name', 'id'))
                            ->default(fn (Ticket $record) => $record->ticket_status_id)
                            ->required(),

                        Textarea::make('action_notes')
                            ->label('Catatan Tindakan / Solusi yang Dilakukan')
                            ->placeholder('Contoh: Kabel LAN diganti baru, koneksi internet normal kembali. Atau: AC telah dicuci dan freon diisi.')
                            ->required()
                            ->rows(3),

                        FileUpload::make('action_photos')
                            ->label('Foto Bukti Tindakan (Opsional)')
                            ->image()
                            ->multiple()
                            ->directory('ticket-action-proofs')
                            ->helperText('Unggah foto kondisi fisik perangkat/ruangan setelah dilakukan perbaikan.'),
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
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Pilihan')
                        ->visible(fn () => auth()->user()?->role === 'admin'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            InternalNotesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
        ];
    }
}
