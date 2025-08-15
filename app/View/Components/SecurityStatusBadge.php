<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SecurityStatusBadge extends Component
{
    public ?string $status;
    public array $colors;

    public function __construct(?string $status)
    {
        $this->status = $status;
        $this->colors = $this->getStatusColors($status);
    }

    protected function getStatusColors(?string $status): array
    {
        return match ($status) {
            'ontime' => [
                'background' => 'bg-green-50 dark:bg-green-900/20',
                'text' => 'text-green-700 dark:text-green-500',
                'ring' => 'ring-green-600/10 dark:ring-green-500/20',
            ],
            'overstay' => [
                'background' => 'bg-red-50 dark:bg-red-900/20',
                'text' => 'text-red-700 dark:text-red-500',
                'ring' => 'ring-red-600/10 dark:ring-red-500/20',
            ],
            default => [
                'background' => 'bg-gray-50 dark:bg-gray-900/20',
                'text' => 'text-gray-700 dark:text-gray-500',
                'ring' => 'ring-gray-600/10 dark:ring-gray-500/20',
            ],
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.security-status-badge');
    }
}
