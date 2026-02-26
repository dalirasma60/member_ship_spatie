<?php

namespace Database\Seeders\User;

use App\Models\Organization\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'asma',
            'last_name'  => 'dalir',
            'username'  => '0640000000',
            'mobile'  => '00000000000',
            'address'  => 'test',
            'password'   => Hash::make('password'), 
        ]);

        // for ($i = 0; $i < 5; $i++) {

        //     User::create([
        //         'first_name' => fake()->firstName,
        //         'last_name'  => fake()->lastName,
        //         'active_organization_id' => 1,
        //         'email'      => fake()->unique()->safeEmail,
        //         'email_verified_at' => now(),
        //         'password'   => Hash::make('password'), 
        //         'remember_token' => Str::random(10),
        //     ]);
        // }
    }
}
