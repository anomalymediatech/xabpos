<template>
  <div class="flex h-screen bg-gray-50" :class="{ 'offline': !isOnline }">
    <!-- Sidebar -->
    <div class="w-20 bg-gray-900 text-white flex flex-col items-center py-8">
      <div class="mb-10">
        <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
          <span class="text-xl font-bold">X</span>
        </div>
      </div>
      
      <nav class="flex-1">
        <ul class="space-y-8">
          <li>
            <Link href="/pos" class="flex flex-col items-center" :class="isActive('/pos') || isActive('/') ? 'text-primary' : 'text-gray-400 hover:text-white'">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
              </svg>
              <span class="text-xs mt-1">POS</span>
            </Link>
          </li>
          <li>
            <Link href="/products" class="flex flex-col items-center" :class="isActive('/products') ? 'text-primary' : 'text-gray-400 hover:text-white'">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
              </svg>
              <span class="text-xs mt-1">Products</span>
            </Link>
          </li>
          <li>
            <Link href="/categories" class="flex flex-col items-center" :class="isActive('/categories') ? 'text-primary' : 'text-gray-400 hover:text-white'">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
              <span class="text-xs mt-1">Categories</span>
            </Link>
          </li>
          <li>
            <Link href="/reports" class="flex flex-col items-center" :class="isActive('/reports') ? 'text-primary' : 'text-gray-400 hover:text-white'">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
              <span class="text-xs mt-1">Reports</span>
            </Link>
          </li>
        </ul>
      </nav>
      
      <div class="mt-auto">
        <button class="flex flex-col items-center text-gray-400 hover:text-white">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
          </svg>
          <span class="text-xs mt-1">Logout</span>
        </button>
      </div>
    </div>
    
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- Topbar -->
      <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="flex items-center justify-between px-6 py-4">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-900">Xabpos</h1>
          </div>
          
          <div class="flex items-center space-x-4">
            <!-- Connection Status -->
            <div class="flex items-center space-x-2">
              <div class="w-3 h-3 rounded-full" :class="isOnline ? 'bg-green-500' : 'bg-red-500'"></div>
              <span class="text-sm text-gray-600" :class="{ 'text-red-600': !isOnline }">
                {{ isOnline ? 'Online' : 'Offline' }}
              </span>
            </div>
            
            <!-- User Info -->
            <div class="flex items-center space-x-2">
              <div class="w-8 h-8 bg-gray-300 rounded-full"></div>
              <span class="text-sm font-medium text-gray-700">Admin</span>
            </div>
          </div>
        </div>
      </header>
      
      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto p-6">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useSync } from '../Core/useSync';

const { isOnline } = useSync();
const page = usePage();

const isActive = (path) => {
  return page.url === path;
};
</script>

<style scoped>
.offline {
  filter: grayscale(0.5);
}
</style>