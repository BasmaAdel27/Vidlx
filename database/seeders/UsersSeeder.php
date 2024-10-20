<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = \App\Models\User::count();
        if($users==0)
            \App\Models\User::create([
                'name'=>"superadmin",
                'email'=>env('DEFAULT_EMAIL'),
                'type'=>'admin',
                'is_active'=>true,
                'email_verified_at'=>date("Y-m-d h:i:s"),
                'password'=>bcrypt(env('DEFAULT_PASSWORD'))
            ]);
    }
}
