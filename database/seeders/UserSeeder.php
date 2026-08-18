<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'Souha',
            'email' => 'souhaaltahhan1@gmail.com',
            //Hash
            'password' => Hash::make('souha123'),

            //bcrypt
            // 'password' => bcrypt('souha123'),
            ]);

        User::create([
            'name' => 'ali',
            'email' => 'ali@gmail.com',
            //Hash
            'password' => Hash::make('ali123'),

            //bcrypt
            // 'password' => bcrypt('souha123'),
            ]);

            DB::table('users')->insert([
                'name' => 'ahmad',
                'email' => 'ahmad@gmail.com',
                'password'=> Hash::make('ahmad123'),
            ]);
    }
}
