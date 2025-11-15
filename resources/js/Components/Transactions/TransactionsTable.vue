<script setup>
import { ref } from 'vue';

const props = defineProps({
    transactions: Array,
});

const search = ref('');
const transactionHeaders = [
    {
        align: 'start', // Optional: aligns the content to the start
        key: 'amount',
        title: 'Amount',
    },
    {
        key: 'doneAt',
        title: 'Done At',
    },
    {
        key: 'transactionType.name',
        title: 'Transaction Type',
    },
    {
        key: 'transactionParty.name',
        title: 'Transaction Party',
    },
];
</script>

<template>
    <div>
        <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
            <div class="flex flex-row justify-end mb-4 w-full">
                <v-btn
                    color="primary"
                    @click="$emit('create-transaction')">
                    Create Transaction
                </v-btn>

            </div>
            <v-card
                title="My Transactions(monthly)"
                flat
            >
                <template v-slot:text>
                    <v-text-field
                        v-model="search"
                        label="Search"
                        prepend-inner-icon="mdi-magnify"
                        variant="outlined"
                        hide-details
                        single-line
                    ></v-text-field>
                </template>

                <v-data-table
                    :headers="transactionHeaders"
                    :items="transactions.data"
                    :search="search"
                ></v-data-table>
            </v-card>
        </div>
    </div>
</template>
