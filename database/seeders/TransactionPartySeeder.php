<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionPartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parties = [
            ['name' => 'Amazon', 'contact_info' => 'contact@amazon.com'],
            ['name' => 'Local Grocery Store', 'contact_info' => null],
            ['name' => 'Employer Co.', 'contact_info' => '+1-555-1234'],
            ['name' => 'Utility Company', 'contact_info' => 'billing@utilities.com'],
            ['name' => 'Bank of Laravel', 'contact_info' => null],
        ];

        foreach ($parties as $party) {
            DB::table('transaction_parties')->insertOrIgnore([
                'name' => $party['name'],
                'contact_info' => $party['contact_info'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
