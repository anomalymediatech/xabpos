<template>
  <AuthenticatedLayout>
    <div class="p-6">
      <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Sales Analytics</h1>
        <p class="text-gray-500">Track your business performance and top-selling items.</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
          <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Daily Sales</p>
            <p class="text-2xl font-bold text-gray-900">{{ formatPrice(stats.daily) }}</p>
          </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
          <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Weekly Sales</p>
            <p class="text-2xl font-bold text-gray-900">{{ formatPrice(stats.weekly) }}</p>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
          <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Monthly Sales</p>
            <p class="text-2xl font-bold text-gray-900">{{ formatPrice(stats.monthly) }}</p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Sales Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
           <h2 class="text-lg font-bold text-gray-900 mb-6">Sales Trends</h2>
           <div class="h-64 flex items-end gap-3 px-2">
             <div v-for="trend in trends" :key="trend.date" class="flex-1 flex flex-col items-center">
               <div 
                 class="w-full bg-primary rounded-t-lg transition-all hover:bg-primary/80 cursor-pointer"
                 :style="{ height: (trend.total / maxTrendTotal * 100) + '%' }"
                 :title="formatPrice(trend.total)"
               ></div>
               <span class="text-[10px] text-gray-400 mt-2 rotate-45 lg:rotate-0">{{ formatDateShort(trend.date) }}</span>
             </div>
           </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Top Selling Products</h2>
          <div class="space-y-4">
            <div v-for="(tp, index) in topProducts" :key="tp.product_id" class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
              <div class="w-8 h-8 bg-primary/10 text-primary font-bold rounded-full flex items-center justify-center">{{ index + 1 }}</div>
              <div class="flex-1">
                <p class="font-semibold text-gray-900">{{ tp.product?.name }}</p>
                <p class="text-xs text-gray-500">{{ tp.total_qty }} units sold</p>
              </div>
              <p class="font-bold text-gray-900">{{ formatPrice(tp.product?.price * tp.total_qty) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Transaction History -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
          <h2 class="text-lg font-bold text-gray-900">Recent Transactions</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead>
              <tr class="bg-gray-50 text-gray-600 text-sm font-semibold border-b border-gray-100">
                <th class="px-6 py-4">Transaction ID</th>
                <th class="px-6 py-4">Total Items</th>
                <th class="px-6 py-4 text-center">Date</th>
                <th class="px-6 py-4 text-right">Amount</th>
                <th class="px-6 py-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
              <tr v-for="tx in transactions" :key="tx.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 font-mono text-sm text-gray-900 uppercase">{{ tx.local_id }}</td>
                <td class="px-6 py-4 text-gray-600">{{ tx.items.length }} items</td>
                <td class="px-6 py-4 text-gray-500 text-center text-sm font-medium">{{ formatDate(tx.created_at) }}</td>
                <td class="px-6 py-4 text-right font-bold text-gray-900">{{ formatPrice(tx.total_amount) }}</td>
                <td class="px-6 py-4 text-right">
                   <button @click="viewDetail(tx)" class="text-primary font-bold hover:underline">View Detail</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Receipt Detail Modal -->
    <div v-if="selectedTransaction" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden p-8 font-mono text-sm border-2 border-dashed border-gray-200">
        <div class="text-center mb-6">
          <h2 class="text-xl font-bold uppercase">XABPOS RECEIPT</h2>
          <p class="text-xs text-gray-500">{{ formatDate(selectedTransaction.created_at) }}</p>
          <p class="text-xs text-gray-500">{{ selectedTransaction.local_id }}</p>
        </div>
        
        <div class="border-y-2 border-dashed border-gray-100 py-4 space-y-2">
          <div v-for="item in selectedTransaction.items" :key="item.id" class="flex justify-between">
            <span class="flex-1">{{ item.product?.name }} x {{ item.quantity }}</span>
            <span>{{ formatPrice(item.price * item.quantity) }}</span>
          </div>
        </div>
        
        <div class="mt-4 space-y-1">
          <div class="flex justify-between font-bold">
            <span>Total</span>
            <span>{{ formatPrice(selectedTransaction.total_amount) }}</span>
          </div>
        </div>
        
        <div class="mt-8 text-center">
          <p class="text-xs">Thank you for your business!</p>
          <button @click="selectedTransaction = null" class="mt-4 w-full py-2 bg-gray-900 text-white rounded-lg font-bold">Close Receipt</button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  stats: Object,
  topProducts: Array,
  trends: Array,
  transactions: Array
});

const selectedTransaction = ref(null);

const maxTrendTotal = computed(() => {
  return Math.max(...props.trends.map(t => t.total), 1);
});

const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString('id-ID', { 
    day: '2-digit', 
    month: 'short', 
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const formatDateShort = (dateString) => {
  return new Date(dateString).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
};

const viewDetail = (tx) => {
  selectedTransaction.value = tx;
};
</script>
