<?php

if (! function_exists('statusLabel')) {
    function statusLabel(string $status): string
    {
        return match ($status) {
            'stocked'        => 'Stocked',
            'low'            => 'Running Low',
            'empty'          => 'Empty',
            'needs_cleaning' => 'Needs Cleaning',
            'out_of_order'   => 'Out of Order',
            default          => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}

if (! function_exists('statusBadge')) {
    function statusBadge(string $status): string
    {
        $classes = match ($status) {
            'stocked'        => 'bg-green-100 text-green-800',
            'low'            => 'bg-yellow-100 text-yellow-800',
            'empty'          => 'bg-red-100 text-red-800',
            'needs_cleaning' => 'bg-orange-100 text-orange-800',
            'out_of_order'   => 'bg-gray-200 text-gray-700',
            default          => 'bg-gray-100 text-gray-600',
        };

        return '<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ' . $classes . '">'
            . esc(statusLabel($status))
            . '</span>';
    }
}
