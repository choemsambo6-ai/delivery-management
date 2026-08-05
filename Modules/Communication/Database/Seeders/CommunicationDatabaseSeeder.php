<?php

namespace Modules\Communication\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CommunicationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(CommunicationCampaignAttachmentTypesTableSeederTableSeeder::class);
        $this->call(CommunicationCampaignBusinessRulesTableSeederTableSeeder::class);
        $this->call(SettingsTableSeederTableSeeder::class);
    }
}
