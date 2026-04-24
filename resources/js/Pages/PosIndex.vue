<template>
  <AuthenticatedLayout>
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
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
              >
              <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            
            <select
              v-model="selectedCategory"
              class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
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
        
        <div class="border-t pt-4 space-y-2 mb-4">
          <div class="flex justify-between text-sm text-gray-600">
            <span>Subtotal</span>
            <span>{{ formatPrice(calculateSubtotal()) }}</span>
          </div>
          <div class="flex justify-between text-sm text-gray-600">
            <span>Tax (11%)</span>
            <span>{{ formatPrice(calculateTax()) }}</span>
          </div>
          <div class="flex justify-between font-bold text-lg text-gray-900 border-t pt-2">
            <span>Total</span>
            <span>{{ formatPrice(calculateTotal()) }}</span>
          </div>
        </div>
        
        <button
          @click="showCheckoutModal = true"
          :disabled="cartItems.length === 0"
          class="w-full py-4 bg-primary text-white rounded-xl font-bold text-lg shadow-lg shadow-primary/20 hover:opacity-90 disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed transition-all transform active:scale-[0.98]"
        >
          Pay {{ formatPrice(calculateTotal()) }}
        </button>
      </div>
    </div>

    <!-- Moka-style Checkout Modal -->
    <div v-if="showCheckoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all animate-in fade-in zoom-in duration-200">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
          <h3 class="text-xl font-bold text-gray-900">Checkout Confirmation</h3>
          <button @click="showCheckoutModal = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        
        <div class="p-6 space-y-4">
          <div class="flex justify-between text-gray-600">
            <span>Items ({{ cartItems.reduce((acc, i) => acc + i.quantity, 0) }})</span>
            <span>{{ formatPrice(calculateSubtotal()) }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Tax (11%)</span>
            <span>{{ formatPrice(calculateTax()) }}</span>
          </div>
          <div class="bg-primary/5 p-4 rounded-xl flex justify-between items-center group">
            <span class="font-semibold text-primary">Total Amount</span>
            <span class="text-2xl font-black text-primary">{{ formatPrice(calculateTotal()) }}</span>
          </div>
        </div>
        
        <div class="p-6 bg-gray-50 flex gap-4">
          <button 
            @click="showCheckoutModal = false"
            class="flex-1 py-3 px-4 border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-100 transition-colors"
          >
            Cancel
          </button>
          <button 
            @click="handlePay"
            class="flex-1 py-3 px-4 bg-primary text-white rounded-xl font-bold hover:opacity-90 transition-opacity flex items-center justify-center gap-2"
          >
            Confirm & Pay
          </button>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div v-if="showSuccessToast" class="fixed bottom-10 right-10 z-50 animate-in slide-in-from-right duration-300">
      <div class="bg-green-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3">
        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
          </svg>
        </div>
        <div>
          <p class="font-bold">Transaction Successful!</p>
          <p class="text-xs text-white/80">Order {{ currentLocalId }} has been recorded.</p>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useSync } from '../Core/useSync';
import db from '../Core/Database';
import AuthenticatedLayout from '../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  products: {
    type: Array,
    default: () => []
  },
  categories: {
    type: Array,
    default: () => []
  }
});

const { isOnline } = useSync();

// UI State
const showCheckoutModal = ref(false);
const showSuccessToast = ref(false);
const currentLocalId = ref('');
const searchQuery = ref('');
const selectedCategory = ref('');

// Reactive data
const products = ref(props.products);
const categories = ref(props.categories);
const cartItems = ref([]);

// Computed properties
const calculateTax = () => calculateSubtotal() * 0.11;
const calculateTotal = () => calculateSubtotal() + calculateTax();

const filteredProducts = computed(() => {
  let result = products.value;
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    result = result.filter(product => 
      product.name.toLowerCase().includes(query)
    );
  }
  
  if (selectedCategory.value !== '') {
    const categoryId = Number(selectedCategory.value);
    result = result.filter(product => product.category_id === categoryId);
  }
  
  return result;
});

// Methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);
};

const calculateSubtotal = () => {
  return cartItems.value.reduce((total, item) => total + (item.price * item.quantity), 0);
};

const getProductById = (id) => {
  return products.value.find(product => product.id === id);
};

const addToCart = async (product) => {
  const existingItem = cartItems.value.find(item => item.product_id === product.id);
  
  if (existingItem) {
    updateQuantity(existingItem.id, existingItem.quantity + 1);
  } else {
    const newItem = {
      id: Date.now(),
      product_id: product.id,
      quantity: 1,
      price: Number(product.price),
      added_at: new Date()
    };
    
    cartItems.value.push(newItem);
    
    // Always save to IndexedDB (offline-first)
    await db.addToCart(newItem).catch(err => console.error('Failed to save cart item:', err));
  }
};

const updateQuantity = async (id, newQuantity) => {
  const item = cartItems.value.find(item => item.id === id);
  
  if (item) {
    if (newQuantity <= 0) {
      removeFromCart(id);
      return;
    }
    
    item.quantity = newQuantity;
    
    // Always update IndexedDB (offline-first)
    await db.updateCartItem(id, { quantity: newQuantity }).catch(err => console.error('Failed to update cart item:', err));
  }
};

const removeFromCart = async (id) => {
  const index = cartItems.value.findIndex(item => item.id === id);
  
  if (index !== -1) {
    cartItems.value.splice(index, 1);
    
    // Always remove from IndexedDB (offline-first)
    await db.deleteCartItem(id).catch(err => console.error('Failed to delete cart item:', err));
  }
};

const clearCart = async () => {
  cartItems.value = [];
  
  // Always clear IndexedDB (offline-first)
  await db.clearCart().catch(err => console.error('Failed to clear cart:', err));
};

const handlePay = async () => {
  if (cartItems.value.length === 0) return;
  
  const totalAmount = calculateSubtotal();
  const localId = `ORD-${Date.now()}-${Math.floor(Math.random() * 1000)}`;
  
  const transactionData = {
    local_id: localId,
    total_amount: totalAmount,
    items: cartItems.value.map(item => ({
      product_id: item.product_id,
      quantity: item.quantity,
      price: item.price
    })),
    created_at: new Date()
  };

  try {
    // 1. Always save to local IndexedDB first
    const orderId = await db.orders.add({
      local_id: transactionData.local_id,
      total_amount: transactionData.total_amount,
      created_at: transactionData.created_at,
      status: 'pending' // Default to pending until synced
    });

    for (const item of transactionData.items) {
      await db.orderItems.add({
        order_id: orderId,
        product_id: item.product_id,
        quantity: item.quantity,
        price: item.price
      });
    }

    // 2. Clear cart locally
    await clearCart();

    // 3. Try to sync to server if online
    if (isOnline.value) {
      const response = await fetch('/api/orders', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify(transactionData)
      });

        if (response.ok) {
        // Mark as completed in local DB
        await db.orders.update(orderId, { status: 'completed' });
      }
    }

    // 4. Success UI Feedback
    currentLocalId.value = transactionData.local_id;
    showCheckoutModal.value = false;
    showSuccessToast.value = true;
    
    // Hide toast after 3 seconds
    setTimeout(() => {
      showSuccessToast.value = false;
    }, 3000);

  } catch (error) {
    console.error('Transaction failed:', error);
    alert('An error occurred during transaction.');
  }
};

// Sync data to IndexedDB
const syncToLocalDB = async () => {
  if (props.products.length > 0) {
    await db.products.clear();
    await db.products.bulkAdd(props.products);
  }
  
  if (props.categories.length > 0) {
    await db.categories.clear();
    await db.categories.bulkAdd(props.categories);
  }
};

// Load data from IndexedDB on mount, or use props
onMounted(async () => {
  // 1. If we have props, update our local refs and sync to Dexie
  if (props.products.length > 0) {
    products.value = props.products;
    categories.value = props.categories;
    await syncToLocalDB();
  } else {
    // 2. If no props (e.g. true offline reload), load from Dexie
    const storedProducts = await db.getProducts();
    if (storedProducts.length > 0) {
      products.value = storedProducts;
    }
    
    const storedCategories = await db.getCategories();
    if (storedCategories.length > 0) {
      categories.value = storedCategories;
    }
  }
  
  // 3. Always load cart items from Dexie (persistent across reloads)
  const storedCartItems = await db.getCartItems();
  cartItems.value = storedCartItems;
});
</script>