<?php

namespace App\Filament\Resources\Tickets\Pages;

use Filament\Facades\Filament;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use daacreators\CreatorsTicketing\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Tickets\TicketResource;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        $user = Filament::auth()->user();
        if (!$user) return [];

        if ($user->role === 'user') {
            return [
                'my_tickets' => Tab::make('Semua Tiket Saya')
                    ->modifyQueryUsing(fn (Builder $query) => 
                        $query->where('user_id', $user->id)
                    )
                    ->badge(Ticket::where('user_id', $user->id)->count())
                    ->icon('heroicon-o-ticket'),

                'in_progress' => Tab::make('Sedang Diproses')
                    ->modifyQueryUsing(fn (Builder $query) => 
                        $query->where('user_id', $user->id)
                            ->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', false))
                    )
                    ->badge(Ticket::where('user_id', $user->id)
                        ->whereHas('status', fn ($q) => $q->where('is_closing_status', false))
                        ->count())
                    ->icon('heroicon-o-arrow-path'),

                'closed' => Tab::make('Selesai')
                    ->modifyQueryUsing(fn (Builder $query) =>
                        $query->where('user_id', $user->id)
                            ->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', true))
                    )
                    ->badge(Ticket::where('user_id', $user->id)
                        ->whereHas('status', fn ($q) => $q->where('is_closing_status', true))
                        ->count())
                    ->icon('heroicon-o-check-circle'),
            ];
        }

        return [
            'all' => Tab::make('Semua Tiket Aktif')
                ->modifyQueryUsing(fn (Builder $query) => 
                    $query->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', false))
                )
                ->badge(Ticket::whereHas('status', fn ($q) => $q->where('is_closing_status', false))->count())
                ->icon('heroicon-o-ticket'),

            'unassigned' => Tab::make('Belum Ditugaskan')
                ->modifyQueryUsing(fn (Builder $query) => 
                    $query->whereNull('assignee_id')
                        ->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', false))
                )
                ->badge(Ticket::whereNull('assignee_id')
                    ->whereHas('status', fn ($q) => $q->where('is_closing_status', false))
                    ->count())
                ->icon('heroicon-o-user-minus'),

            'assigned_to_me' => Tab::make('Tugas Saya')
                ->modifyQueryUsing(fn (Builder $query) => 
                    $query->where('assignee_id', $user->id)
                        ->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', false))
                )
                ->badge(Ticket::where('assignee_id', $user->id)
                    ->whereHas('status', fn ($q) => $q->where('is_closing_status', false))
                    ->count())
                ->icon('heroicon-o-user-circle'),

            'closed' => Tab::make('Selesai / Ditutup')
                ->modifyQueryUsing(fn (Builder $query) =>
                    $query->whereHas('status', fn (Builder $q) => $q->where('is_closing_status', true))
                )
                ->badge(Ticket::whereHas('status', fn ($q) => $q->where('is_closing_status', true))->count())
                ->icon('heroicon-o-check-circle'),
        ];
    }
}
