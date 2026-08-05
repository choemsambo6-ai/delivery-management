<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class UserDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $this->call(RolesTableSeederTableSeeder::class);
        $this->call(UsersTableSeederTableSeeder::class);
        $this->call(SettingsTableSeeder::class);
    }
}
