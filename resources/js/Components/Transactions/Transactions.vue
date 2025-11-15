<script setup>
import TransactionsTable from "@/Components/Transactions/TransactionsTable.vue";
import TransactionForm from "@/Components/Transactions/TransactionForm.vue";

const props = defineProps({
    transactions: Array,
});
</script>

<template>
    <div>
        <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
<!--            <ApplicationLogo class="block h-12 w-auto" />-->

            <TransactionsTable :transactions="transactions"/>
<!--            <TransactionForm/>-->
        </div>
    </div>
</template>
