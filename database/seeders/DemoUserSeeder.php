<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Admin User', 'admin@example.com', 'admin', 'Demo@Admin123!'],
            ['Operations Agent', 'ops.agent@example.com', 'operations', 'Demo@Ops123!'],
            ['Medical Coordinator', 'med.coord@example.com', 'medical', 'Demo@Med123!'],
            ['Finance User', 'finance@example.com', 'finance', 'Demo@Fin123!'],
            ['Partner', 'partner@example.com', 'partner', 'Demo@Partner123!'],
            ['Patient', 'patient@example.com', 'patient', 'Demo@Patient123!'],
        ];

        foreach ($users as [$name, $email, $role, $password]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
            ]);
        }
    }
}
