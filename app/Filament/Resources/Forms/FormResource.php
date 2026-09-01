<?php

namespace App\Filament\Resources\Forms;

use BackedEnum;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\TernaryFilter;
use daacreators\CreatorsTicketing\Models\Form;
use Filament\Schemas\Components\Utilities\Set;
use daacreators\CreatorsTicketing\Filament\Resources\Forms\Pages;
use daacreators\CreatorsTicketing\Filament\Resources\Forms\RelationManagers\FieldsRelationManager;
use Illuminate\Database\Eloquent\Model;

class FormResource extends Resource
{
    protected static ?string $model = Form::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-document-duplicate';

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
        return 'Formulir Layanan';
    }

    public static function getModelLabel(): string
    {
        return 'Formulir Layanan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Formulir Layanan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Formulir')
                ->placeholder('Contoh: Formulir Pengaduan IPSRS & Prakarya')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

            TextInput::make('slug')
                ->label('Slug URL')
                ->required()
                ->maxLength(255)
                ->unique(Form::class, 'slug', ignoreRecord: true),

            Textarea::make('description')
                ->label('Keterangan / Petunjuk Pengisian')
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
                    ->label('Nama Formulir')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('fields_count')
                    ->counts('fields')
                    ->label('Jumlah Kolom Input')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('departments_count')
                    ->counts('departments')
                    ->label('Digunakan di Bagian')
                    ->badge()
                    ->color('success'),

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
                    ->boolean(),
            ])
            ->actions([
                EditAction::make()->label('Kelola Kolom & Ubah'),
                DeleteAction::make()->label('Hapus'),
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
            FieldsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListForms::route('/'),
            'create' => Pages\CreateForm::route('/create'),
            'edit' => Pages\EditForm::route('/{record}/edit'),
        ];
    }
}
