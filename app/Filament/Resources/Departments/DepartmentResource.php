<?php

namespace App\Filament\Resources\Departments;

use BackedEnum;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use daacreators\CreatorsTicketing\Models\Form;
use Filament\Schemas\Components\Utilities\Set;
use daacreators\CreatorsTicketing\Models\Department;
use daacreators\CreatorsTicketing\Filament\Resources\Departments\Pages;
use daacreators\CreatorsTicketing\Filament\Resources\Departments\RelationManagers\AgentsRelationManager;
use Illuminate\Database\Eloquent\Model;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-building-office-2';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Sistem Tiket Helpdesk';
    }

    public static function getNavigationLabel(): string
    {
        return 'Bagian / Unit Layanan';
    }

    public static function getModelLabel(): string
    {
        return 'Bagian Layanan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Bagian / Unit Layanan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Bagian / Unit')
                ->placeholder('Contoh: IT & SIMRS / IPSRS & Prakarya / Elektromedik')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

            TextInput::make('slug')
                ->label('Slug URL')
                ->required()
                ->maxLength(255)
                ->unique(Department::class, 'slug', ignoreRecord: true),

            Select::make('visibility')
                ->label('Visibilitas Layanan')
                ->required()
                ->options([
                    'public' => 'Publik (Dapat dipilih semua unit ruangan)',
                    'internal' => 'Internal (Khusus internal petugas)',
                ])
                ->default('public')
                ->helperText('Pilih Publik agar unit ini muncul di form pengaduan depan'),

            Select::make('form_id')
                ->label('Formulir Laporan Terkait')
                ->options(Form::where('is_active', true)->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->helperText('Pilih formulir input yang digunakan untuk bagian ini')
                ->dehydrated(false),

            Textarea::make('description')
                ->label('Deskripsi Tugas & Cakupan Layanan')
                ->rows(3)
                ->maxLength(65535)
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('Status Aktif')
                ->required()
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Bagian / Unit')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('form_name')
                    ->label('Formulir Aktif')
                    ->badge()
                    ->color('info')
                    ->getStateUsing(function (Department $record) {
                        return $record->forms()->first()?->name ?? 'Belum Ada';
                    }),

                TextColumn::make('visibility')
                    ->label('Visibilitas')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'public' ? 'Publik' : 'Internal')
                    ->color(fn (string $state): string => match ($state) {
                        'public' => 'success',
                        'internal' => 'warning',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Filter Status Aktif')
                    ->boolean()
                    ->trueLabel('Hanya Aktif')
                    ->falseLabel('Hanya Non-Aktif'),
            ])
            ->actions([
                EditAction::make()->label('Ubah'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Pilihan'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            AgentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
