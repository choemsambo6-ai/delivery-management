<?php

namespace Modules\Loan\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class LoanDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $this->call(LoanChargeOptionsTableSeeder::class);
        $this->call(LoanChargeTypesTableSeeder::class);
        $this->call(LoanCreditChecksTableSeeder::class);
        $this->call(LoanTransactionProcessingStrategiesTableSeeder::class);
        $this->call(LoanTransactionTypesTableSeeder::class);
        $this->call(SettingTableSeeder::class);
    }
}
