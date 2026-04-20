<template>
  <div class="flex h-full gap-6">
    <!-- Product Grid Section -->
    <div class="flex-1">
      <!-- Search and Filter Section -->
      <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center gap-4">
          <div class="flex-1 relative">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search products..."
              class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
            <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          
          <select
            v-model="selectedCategory"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="">All Categories</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
      </div>
      
      <!-- Products Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div
          v-for="product in filteredProducts"
          :key="product.id"
          class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer p-4"
          @click="addToCart(product)"
        >
          <div class="aspect-square bg-gray-100 rounded-lg mb-3 flex items-center justify-center">
            <img v-if="product.image" :src="product.image" :alt="product.name" class="w-full h-full object-cover rounded-lg">
            <div v-else class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center">
              <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          </div>
          
          <h3 class="font-semibold text-gray-900 truncate">{{ product.name }}</h3>
          <p class="text-sm text-gray-500 mb-2">{{ formatPrice(product.price) }}</p>
          <p class="text-xs text-gray-400">Stock: {{ product.stock }}</p>
        </div>
      </div>
      
      <!-- Empty State -->
      <div v-if="filteredProducts.length === 0" class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
        <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter</p>
      </div>
    </div>
    
    <!-- Transaction Cart Section -->
    <div class="w-96 bg-white rounded-lg shadow-sm p-6 h-fit sticky top-6">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-900">Transaction Cart</h2>
        <button
          v-if="cartItems.length > 0"
          @click="clearCart"
          class="text-sm text-red-600 hover:text-red-700"
        >
          Clear All
        </button>
      </div>
      
      <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
        <div
          v-for="item in cartItems"
          :key="item.id"
          class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
        >
          <div class="flex-1">
            <h3 class="font-medium text-gray-900">{{ getProductById(item.product_id)?.name }}</h3>
            <p class="text-sm text-gray-500">
              {{ item.quantity }} × {{ formatPrice(item.price) }}
            </p>
          </div>
          
          <div class="flex items-center space-x-2">
            <button
              @click="updateQuantity(item.id, item.quantity - 1)"
              class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300"
              :disabled="item.quantity <= 1"
            >
              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
              </svg>
            </button>
            
            <span class="w-8 text-center font-medium">{{ item.quantity }}</span>
            
            <button
              @click="updateQuantity(item.id, item.quantity + 1)"
              class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300"
            >
              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
            </button>
            
            <button
              @click="removeFromCart(item.id)"
              class="ml-2 text-red-500 hover:text-red-700"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <div v-if="cartItems.length === 0" class="text-center py-8">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          <p class="mt-2 text-sm text-gray-500">Your cart is empty</p>
        </div>
      </div>
      
      <div class="border-t pt-4">
        <div class="flex justify-between mb-4">
          <span class="text-gray-600">Subtotal</span>
          <span class="font-medium">{{ formatPrice(calculateSubtotal()) }}</span>
        </div>
        
        <button
          @click="handlePay"
          :disabled="cartItems.length === 0"
          class="w-full py-3 bg-blue-500 text-white rounded-lg font-medium hover:bg-blue-600 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
        >
          Pay {{ formatPrice(calculateSubtotal()) }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useSync } from '../Core/useSync';
import db from '../Core/Database';

const { isOnline } = useSync();

// Reactive data
const products = ref([]);
const categories = ref([]);
const cartItems = ref([]);
const searchQuery = ref('');
const selectedCategory = ref('');

// Computed properties
const filteredProducts = computed(() => {
  let result = products.value;
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    result = result.filter(product => 
      product.name.toLowerCase().includes(query) || 
      product.sku.toLowerCase().includes(query)
    );
  }
  
  if (selectedCategory.value) {
    result = result.filter(product => product.category_id === selectedCategory.value);
  }
  
  return result;
});

// Methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(price);
};

const calculateSubtotal = () => {
  return cartItems.value.reduce((total, item) => total + (item.price * item.quantity), 0);
};

const getProductById = (id) => {
  return products.value.find(product => product.id === id);
};

const addToCart = (product) => {
  const existingItem = cartItems.value.find(item => item.product_id === product.id);
  
  if (existingItem) {
    updateQuantity(existingItem.id, existingItem.quantity + 1);
  } else {
    const newItem = {
      id: Date.now(),
      product_id: product.id,
      quantity: 1,
      price: product.price,
      added_at: new Date()
    };
    
    cartItems.value.push(newItem);
    
    // Save to IndexedDB
    if (isOnline.value) {
      db.addToCart(newItem);
    }
  }
};

const updateQuantity = (id, newQuantity) => {
  const item = cartItems.value.find(item => item.id === id);
  
  if (item) {
    if (newQuantity <= 0) {
      removeFromCart(id);
      return;
    }
    
    item.quantity = newQuantity;
    
    // Update IndexedDB
    if (isOnline.value) {
      db.updateCartItem(id, { quantity: newQuantity });
    }
  }
};

const removeFromCart = (id) => {
  const index = cartItems.value.findIndex(item => item.id === id);
  
  if (index !== -1) {
    cartItems.value.splice(index, 1);
    
    // Remove from IndexedDB
    if (isOnline.value) {
      db.deleteCartItem(id);
    }
  }
};

const clearCart = () => {
  cartItems.value = [];
  
  // Clear IndexedDB
  if (isOnline.value) {
    db.clearCart();
  }
};

const handlePay = () => {
  // Implement payment logic
  console.log('Processing payment for:', cartItems.value, 'Total:', calculateSubtotal());
  
  // Show success message
  alert(`Payment successful! Total: ${formatPrice(calculateSubtotal())}`);
  
  // Clear cart
  clearCart();
};

// Load data from IndexedDB on mount
onMounted(async () => {
  // Load products from IndexedDB
  const storedProducts = await db.getProducts();
  if (storedProducts.length > 0) {
    products.value = storedProducts;
  }
  
  // Load categories from IndexedDB
  const storedCategories = await db.getCategories();
  if (storedCategories.length > 0) {
    categories.value = storedCategories;
  }
  
  // Load cart items from IndexedDB
  const storedCartItems = await db.getCartItems();
  cartItems.value = storedCartItems;
});
</script>