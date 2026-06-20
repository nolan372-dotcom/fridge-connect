<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Entities\User;

class CoordinatorSeeder extends Seeder
{
    public function run(): void
    {
        $users = new UserModel();

        if ($users->where('username', 'coordinator')->first()) {
            return; // already exists
        }

        $user = new User(['username' => 'coordinator']);
        $users->save($user);

        $user = $users->findById($users->getInsertID());

        $user->createEmailIdentity([
            'email'    => 'coordinator@fridgeconnect.local',
            'password' => 'password',
        ]);

        $users->activate($user);
    }
}
