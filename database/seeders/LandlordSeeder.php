<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;

class LandlordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $password = getenv('DEMO_LANDLORD_PASSWORD');
        if (!app()->environment('local', 'testing') || !is_string($password) || strlen($password) < 16) {
            throw new \RuntimeException('Use a local demo and set DEMO_LANDLORD_PASSWORD (at least 16 characters).');
        }
        DB::connection('landlord')->table('users')->insert([
            'name' => 'Admin Demo',
            'email' => 'admin@example.test',
            'password' => Hash::make($password),
            'role' => 'superadmin',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ]);
    }
}
