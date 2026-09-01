<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use daacreators\CreatorsTicketing\Models\Department;
use daacreators\CreatorsTicketing\Models\Ticket;

class TicketDepartmentChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;
    protected ?string $pollingInterval = '10s';

    public static function canView(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'agent']);
    }

    public function getHeading(): ?string
    {
        return 'Distribusi Laporan per Bagian / Unit Layanan';
    }

    protected function getData(): array
    {
        $departments = Department::all();

        $labels = [];
        $data = [];
        $backgroundColors = [
            '#6366f1', // Indigo (IT)
            '#f59e0b', // Amber (IPSRS)
            '#ec4899', // Pink (Elektromedik)
            '#10b981', // Emerald (Umum)
            '#8b5cf6', // Purple
            '#06b6d4', // Cyan
        ];

        foreach ($departments as $dept) {
            $count = Ticket::where('department_id', $dept->id)->count();
            $labels[] = $dept->name;
            $data[] = $count;
        }

        if (empty($labels)) {
            $labels = ['IT & SIMRS', 'IPSRS & Prakarya', 'Elektromedik', 'Umum & Logistik'];
            $data = [0, 0, 0, 0];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Tiket',
                    'data' => $data,
                    'backgroundColor' => array_slice($backgroundColors, 0, count($data)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
