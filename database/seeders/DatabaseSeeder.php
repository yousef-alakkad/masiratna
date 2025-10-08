<?php

namespace Database\Seeders;

use App\Models\member;
use App\Models\Session;
use App\Models\SessionBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::create([
            'name'=>'Admin',
            'email'=>'admin@admin.admin',
            'password'=>bcrypt('@event#admin#2025@')
        ]);
    }
}
