<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        $central = DB::connection('landlord');
        $tenant = DB::connection('tenant');
        $key = $tenant->getDatabaseName();
        $labels = ['p7_pagi'=>'Embun Pagi', 'p7_senja'=>'Pelita Senja'];
        $password = getenv('DEMO_LANDLORD_PASSWORD');
        foreach ([$central, $tenant] as $db) {
            if (!app()->environment('local', 'testing') || !in_array($db->getConfig('host'), ['127.0.0.1','localhost'], true)
                || $central->getDatabaseName() !== 'p7_paroki' || !isset($labels[$key]) || strlen((string) $password) < 16) {
                throw new \RuntimeException('Gunakan basis data demo lokal dan sandi uji acak.');
            }
        }
        $label = $labels[$key];
        $slug = substr($key, 3);
        if (!$central->table('users')->where('email', 'admin@example.test')->exists()) {
            $this->call(LandlordSeeder::class);
        }
        $email = $slug.'@example.test';
        $account = ['name'=>'Pengelola '.$label, 'password'=>Hash::make($password), 'created_at'=>now(), 'updated_at'=>now()];
        $central->table('users')->updateOrInsert(['email'=>$email], $account+['role'=>'tenant']);
        $central->table('tenants')->updateOrInsert(['domain'=>$slug.'.localhost'], [
            'name'=>$label, 'nama_paroki'=>'Paroki '.$label, 'database'=>$key,
            'user_id'=>$central->table('users')->where('email',$email)->value('id'),
            'alamat'=>'Kompleks Demo '.$label, 'logo'=>'demo.svg', 'created_at'=>now(), 'updated_at'=>now(),
        ]);
        $tenant->table('users')->updateOrInsert(['email'=>$email], $account+['role'=>'admin', 'status'=>'Tervalidasi']);
        $tenant->table('lingkungans')->updateOrInsert(['id'=>1], ['nama_lingkungan'=>'Wilayah '.$label,'batasan_wilayah'=>'Zona demo']);
        $tenant->table('kbgs')->updateOrInsert(['id'=>1], ['lingkungan_id'=>1,'nama_kbg'=>'Kelompok '.$label,'batasan_wilayah'=>'Zona demo']);
        $tenant->table('settings')->updateOrInsert(['id'=>1], ['umur_baptis'=>1,'umur_komuni'=>10]);
    }
}
