<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use daacreators\CreatorsTicketing\Models\Ticket;
use daacreators\CreatorsTicketing\Models\TicketStatus;

class TicketStatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $user = auth()->user();
        $isUser = $user?->role === 'user';

        $baseQuery = Ticket::query();
        if ($isUser && $user) {
            $baseQuery->where('user_id', $user->id);
        }

        $totalTickets = (clone $baseQuery)->count();

        // New / Waiting tickets
        $newStatusIds = TicketStatus::where('is_default_for_new', true)
            ->orWhere('name', 'like', '%baru%')
            ->orWhere('name', 'like', '%open%')
            ->pluck('id');
        $newTicketsCount = (clone $baseQuery)->whereIn('ticket_status_id', $newStatusIds)->count();

        // In Progress / Sedang Dikerjakan
        $progressStatusIds = TicketStatus::where('name', 'like', '%progress%')
            ->orWhere('name', 'like', '%proses%')
            ->orWhere('name', 'like', '%assigned%')
            ->orWhere('name', 'like', '%ditugaskan%')
            ->pluck('id');
        $inProgressCount = (clone $baseQuery)->whereIn('ticket_status_id', $progressStatusIds)->count();

        // Closed / Selesai
        $closedStatusIds = TicketStatus::where('is_closing_status', true)
            ->orWhere('name', 'like', '%selesai%')
            ->orWhere('name', 'like', '%resolved%')
            ->orWhere('name', 'like', '%closed%')
            ->pluck('id');
        $resolvedCount = (clone $baseQuery)->whereIn('ticket_status_id', $closedStatusIds)->count();

        // Last 7 days trend
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) use ($baseQuery) {
            $date = now()->subDays($daysAgo)->toDateString();
            return (clone $baseQuery)->whereDate('created_at', $date)->count();
        })->toArray();

        return [
            Stat::make($isUser ? 'Total Laporan Saya' : 'Total Seluruh Pengaduan', (string) $totalTickets)
                ->description($isUser ? 'Laporan yang telah Anda ajukan' : 'Seluruh tiket masuk RS')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info')
                ->chart($last7Days),

            Stat::make($isUser ? 'Menunggu Respon' : 'Tiket Baru (Menunggu)', (string) $newTicketsCount)
                ->description($isUser ? 'Belum ditindaklanjuti teknisi' : 'Belum ditangani teknisi')
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color($newTicketsCount > 0 ? 'danger' : 'success'),

            Stat::make('Sedang Dikerjakan', (string) $inProgressCount)
                ->description($isUser ? 'Dalam penanganan teknisi' : 'Dalam proses perbaikan')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('warning'),

            Stat::make('Selesai / Tuntas', (string) $resolvedCount)
                ->description($isUser ? 'Kendala Anda telah diselesaikan' : 'Kendala berhasil diselesaikan')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}
