<?php

namespace App\Filament\Resources\TicketStatuses;

use BackedEnum;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ColorColumn;
use Filament\Forms\Components\ColorPicker;
use Filament\Schemas\Components\Utilities\Set;
use daacreators\CreatorsTicketing\Models\TicketStatus;
use daacreators\CreatorsTicketing\Filament\Resources\TicketStatuses\Pages;
use Illuminate\Database\Eloquent\Model;

class TicketStatusResource extends Resource
{
    protected static ?string $model = TicketStatus::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-tag';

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
        return 'Status Tiket';
    }

    public static function getModelLabel(): string
    {
        return 'Status Tiket';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Status Tiket';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Status')
                ->placeholder('Contoh: Menunggu Respon / Sedang Dikerjakan / Selesai')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique(TicketStatus::class, 'slug', ignoreRecord: true),

            ColorPicker::make('color')
                ->label('Warna Label Badge')
                ->required(),

            Toggle::make('is_default_for_new')
                ->label('Status Standar untuk Tiket Baru')
                ->helperText('Status ini akan otomatis diberikan saat pelapor pertama kali mengirim tiket.'),

            Toggle::make('is_closing_status')
                ->label('Status Penutupan (Selesai)')
                ->helperText('Tiket dengan status ini dianggap telah tuntas dalam rekap laporan.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Status')
                    ->searchable()
                    ->weight('bold'),

                ColorColumn::make('color')
                    ->label('Warna Badge'),

                IconColumn::make('is_default_for_new')
                    ->boolean()
                    ->label('Default Tiket Baru'),

                IconColumn::make('is_closing_status')
                    ->boolean()
                    ->label('Status Selesai'),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->reorderable('order_column')
            ->filters([
                //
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTicketStatuses::route('/'),
            'create' => Pages\CreateTicketStatus::route('/create'),
            'edit' => Pages\EditTicketStatus::route('/{record}/edit'),
        ];
    }
}
