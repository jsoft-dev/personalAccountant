<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => (float) $this->amount, // Cast amount to a float for clean JSON
            'routinePeriod' => $this->routine_period, // Custom property name (camelCase)
            'doneAt' => Carbon::parse($this->done_at)->format('Y-m-d H:i'), // Format the date
            'transactionType' => new TransactionTypeResource($this->whenLoaded('transactionType')),
            'transactionParty' => $this->whenLoaded('transactionParty', function () {
                return [
                    'id' => $this->transactionParty->id,
                    'name' => $this->transactionParty->name,
                    'contactInfo' => $this->transactionParty->contact_info,
                ];
            }),

            // Example of a completely custom calculated property:
            'isExpense' => $this->amount < 0,
        ];
    }
}
