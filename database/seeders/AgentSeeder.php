<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\Agent;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agent::create([

            'name' => 'Admin Livechat',

            'email' => 'admin@gmail.com',

            'password' => Hash::make('12345678'),

            'status' => 'offline'
        ]);

        Agent::create([

            'name' => 'Agent Support',

            'email' => 'agent@gmail.com',

            'password' => Hash::make('12345678'),

            'status' => 'offline'
        ]);
    }
}