<?php

namespace Database\Seeders;

use App\Models\TransactionParty;
use App\Models\TransactionType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch IDs for common transaction types and parties
        $incomeType = TransactionType::where('name', 'Income')->first()->id;
        $expenseType = TransactionType::where('name', 'Expense')->first()->id;

        $amazonParty = TransactionParty::where('name', 'Amazon')->first()->id;
        $employerParty = TransactionParty::where('name', 'Employer Co.')->first()->id;

        $transactions = [
            [
                'amount' => '120.50',
                'routine_period' => null,
                'done_at' => Carbon::now()->subDays(5),
                'transaction_type_id' => $expenseType,
                'transaction_party_id' => $amazonParty,
            ],
            [
                'amount' => '3500.00',
                'routine_period' => 'Monthly',
                'done_at' => Carbon::now()->subDays(10),
                'transaction_type_id' => $incomeType,
                'transaction_party_id' => $employerParty,
            ],
            [
                'amount' => '45.00',
                'routine_period' => null,
                'done_at' => Carbon::now()->subDays(2),
                'transaction_type_id' => $expenseType,
                'transaction_party_id' => $amazonParty, // Reusing Amazon ID
            ],
        ];

        foreach ($transactions as $transaction) {
            DB::table('transactions')->insert([
                'amount' => $transaction['amount'],
                'routine_period' => $transaction['routine_period'],
                'done_at' => $transaction['done_at'],
                'transaction_type_id' => $transaction['transaction_type_id'],
                'transaction_party_id' => $transaction['transaction_party_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
