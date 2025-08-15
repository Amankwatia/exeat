<?php

namespace App\View\Components;

use Illuminate\View\Component;

class StatusBadge extends Component
{
    public string $status;
    public array $colors;

    public function __construct(string $status)
    {
        $this->status = $status;
        $this->colors = $this->getStatusColors($status);
    }

    protected function getStatusColors(string $status): array
    {
        return match ($status) {
            'pending' => [
                'background' => 'bg-amber-50 dark:bg-amber-900/20',
                'text' => 'text-amber-700 dark:text-amber-500',
                'ring' => 'ring-amber-600/10 dark:ring-amber-500/20',
            ],
            'approved' => [
                'background' => 'bg-emerald-50 dark:bg-emerald-900/20',
                'text' => 'text-emerald-700 dark:text-emerald-500',
                'ring' => 'ring-emerald-600/10 dark:ring-emerald-500/20',
            ],
            'rejected' => [
                'background' => 'bg-rose-50 dark:bg-rose-900/20',
                'text' => 'text-rose-700 dark:text-rose-500',
                'ring' => 'ring-rose-600/10 dark:ring-rose-500/20',
            ],
            'departed' => [
                'background' => 'bg-indigo-50 dark:bg-indigo-900/20',
                'text' => 'text-indigo-700 dark:text-indigo-500',
                'ring' => 'ring-indigo-600/10 dark:ring-indigo-500/20',
            ],
            default => [
                'background' => 'bg-slate-50 dark:bg-slate-900/20',
                'text' => 'text-slate-700 dark:text-slate-500',
                'ring' => 'ring-slate-600/10 dark:ring-slate-500/20',
            ],
        };
    }

    public function render()
    {
        return view('components.status-badge');
    }
}
