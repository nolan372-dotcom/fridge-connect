<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'coordinator';

    public array $groups = [
        'coordinator' => [
            'title'       => 'Coordinator',
            'description' => 'Can manage fridges, tasks, volunteers, and pickups.',
        ],
    ];

    public array $permissions = [];
    public array $matrix      = ['coordinator' => []];
}
