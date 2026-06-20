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

if (! function_exists('statusStripLabel')) {
    function statusStripLabel(string $status): string
    {
        return match ($status) {
            'stocked'        => 'Good',
            'low'            => 'Low',
            'empty'          => 'Empty',
            'needs_cleaning' => 'Cleaning',
            'out_of_order'   => 'Down',
            default          => ucfirst($status),
        };
    }
}

if (! function_exists('timeSince')) {
    function timeSince(?string $datetime): ?string
    {
        if ($datetime === null) {
            return null;
        }
        $diff = (new \DateTime())->diff(new \DateTime($datetime));
        if ($diff->days >= 1) {
            return $diff->days . ' day' . ($diff->days !== 1 ? 's' : '');
        }
        if ($diff->h >= 1) {
            return $diff->h . ' hour' . ($diff->h !== 1 ? 's' : '');
        }
        $m = max(1, $diff->i);
        return $m . ' minute' . ($m !== 1 ? 's' : '');
    }
}

if (! function_exists('statusBadge')) {
    function statusBadge(string $status): string
    {
        return '<span class="badge badge-' . esc($status) . '">'
            . esc(statusLabel($status))
            . '</span>';
    }
}

if (! function_exists('taskTypeLabel')) {
    function taskTypeLabel(string $type): string
    {
        return match ($type) {
            'restock' => 'Restock',
            'clean'   => 'Clean',
            'repair'  => 'Repair',
            'other'   => 'Other',
            default   => ucfirst($type),
        };
    }
}

if (! function_exists('taskTypeBadge')) {
    function taskTypeBadge(string $type): string
    {
        return '<span class="badge badge-task-' . esc($type) . '">'
            . esc(taskTypeLabel($type))
            . '</span>';
    }
}

if (! function_exists('donorTypeLabel')) {
    function donorTypeLabel(string $type): string
    {
        return match ($type) {
            'business'   => 'Business',
            'individual' => 'Individual',
            default      => ucfirst($type),
        };
    }
}

if (! function_exists('donorTypeBadge')) {
    function donorTypeBadge(string $type): string
    {
        return '<span class="badge badge-donor-' . esc($type) . '">'
            . esc(donorTypeLabel($type))
            . '</span>';
    }
}
