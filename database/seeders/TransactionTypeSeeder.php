<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Income',
            'Expense',
            'Transfer (Out)',
            'Transfer (In)',
            'Investment',
            'Saving',
        ];

        foreach ($types as $type) {
            DB::table('transaction_types')->insertOrIgnore([
                'name' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
