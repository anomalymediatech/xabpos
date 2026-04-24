<template>
  <AuthenticatedLayout>
    <div class="p-6">
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Product Management</h1>
          <p class="text-gray-500">Manage your menu items, pricing, and inventory levels.</p>
        </div>
        <div class="flex gap-3">
          <button 
            @click="openCategoryModal()"
            class="px-4 py-2 border border-primary text-primary rounded-lg font-semibold hover:bg-primary/5 transition-colors flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Quick Category
          </button>
          <button 
            @click="openModal()"
            class="px-4 py-2 bg-primary text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Product
          </button>
        </div>
      </div>

      <!-- Search & Filters (Optional but good for UX) -->
      <div class="mb-6 flex gap-4">
        <div class="relative flex-1">
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search products..." 
            class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
          >
          <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div 
          v-for="product in filteredProducts" 
          :key="product.id"
          class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group hover:shadow-md transition-shadow"
        >
          <div class="aspect-video bg-gray-100 relative group">
            <img 
              v-if="product.image" 
              :src="product.image" 
              class="w-full h-full object-cover"
              :alt="product.name"
            >
            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
              <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
              <button @click="openModal(product)" class="p-2 bg-white text-gray-900 rounded-full hover:bg-gray-100 shadow-lg transition-transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
              </button>
              <button @click="deleteProduct(product)" class="p-2 bg-white text-red-600 rounded-full hover:bg-gray-100 shadow-lg transition-transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
              </button>
            </div>
          </div>
          
          <div class="p-5">
            <div class="flex items-start justify-between mb-2">
              <div class="flex-1 min-w-0 mr-2">
                <h3 class="font-bold text-gray-900 truncate" :title="product.name">{{ product.name }}</h3>
                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 bg-gray-100 text-gray-600 rounded uppercase tracking-wider">
                  {{ product.category?.name || 'No Category' }}
                </span>
              </div>
              <p class="font-bold text-primary whitespace-nowrap">{{ formatPrice(product.price) }}</p>
            </div>
            
            <div class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100 mt-4">
              <span>Stock: <span class="font-bold" :class="product.stock < 10 ? 'text-red-500' : 'text-gray-900'">{{ product.stock }}</span></span>
              <button 
                @click="openStockModal(product)"
                class="text-xs font-bold text-primary hover:underline"
              >
                Adjust Stock
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Add/Edit Product Modal -->
      <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] flex flex-col shadow-2xl animate-in zoom-in duration-200">
          <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">{{ editingProduct ? 'Edit Product' : 'Create New Product' }}</h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600 outline-none"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
          </div>
          
          <div class="p-6 overflow-y-auto">
            <form @submit.prevent="submitForm" class="grid grid-cols-2 gap-6">
              <div class="col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Name</label>
                <input v-model="form.name" type="text" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="e.g. Avocado Toast">
                <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
              </div>
              
              <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">SKU (Optional)</label>
                <input v-model="form.sku" type="text" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="PROD-001">
              </div>
              
              <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price (IDR)</label>
                <input v-model="form.price" type="number" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="0">
              </div>
              
              <div class="col-span-1">
                <div class="flex items-center justify-between mb-2">
                  <label class="block text-sm font-semibold text-gray-700">Category</label>
                  <button @click.prevent="openCategoryModal()" class="text-[10px] font-bold text-primary uppercase hover:underline">+ New Category</button>
                </div>
                <select v-model="form.category_id" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all bg-white">
                  <option value="" disabled>Select category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
              </div>
              
              <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Initial Stock</label>
                <input v-model="form.stock" type="number" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="0">
              </div>
              
              <div class="col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image</label>
                <div class="flex items-center gap-6 p-4 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                  <div class="w-24 h-24 bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm flex-shrink-0">
                    <img v-if="previewImage" :src="previewImage" class="w-full h-full object-cover">
                    <div v-else class="w-full h-full flex items-center justify-center text-gray-300">
                      <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                  </div>
                  <div class="flex-1">
                    <input 
                      type="file" 
                      id="product-image" 
                      class="hidden" 
                      @change="handleFileChange"
                      accept="image/*"
                    >
                    <label 
                      for="product-image" 
                      class="inline-block px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 cursor-pointer hover:bg-gray-50 transition-colors shadow-sm"
                    >
                      Choose File
                    </label>
                    <p class="mt-2 text-xs text-gray-500">Max size 2MB. Format: JPG, PNG, WEBP.</p>
                  </div>
                </div>
              </div>
              
              <div class="col-span-2 flex gap-4 pt-4 border-t border-gray-50 mt-4">
                <button 
                  type="button" 
                  @click="closeModal" 
                  class="flex-1 py-3 px-4 border border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition-colors"
                >
                  Cancel
                </button>
                <button 
                  type="submit" 
                  :disabled="form.processing" 
                  class="flex-1 py-3 px-4 bg-primary text-white rounded-xl font-black hover:opacity-90 disabled:opacity-50 transition-opacity shadow-lg shadow-primary/20"
                >
                  <span v-if="form.processing">Processing...</span>
                  <span v-else>{{ editingProduct ? 'Update Product' : 'Create Product' }}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Quick Category Modal -->
      <div v-if="isCategoryModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl animate-in zoom-in duration-200">
          <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Add Quick Category</h3>
            <button @click="isCategoryModalOpen = false" class="text-gray-400 hover:text-gray-600 outline-none"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
          </div>
          <form @submit.prevent="submitCategoryForm" class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Category Name</label>
              <input v-model="categoryForm.name" type="text" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="e.g. Dessert">
              <p v-if="categoryForm.errors.name" class="text-red-500 text-xs mt-1">{{ categoryForm.errors.name }}</p>
            </div>
            <div class="flex gap-3 pt-2">
              <button 
                type="button" 
                @click="isCategoryModalOpen = false" 
                class="flex-1 py-2 px-4 border border-gray-300 text-gray-700 rounded-lg font-bold hover:bg-gray-50"
              >
                Cancel
              </button>
              <button 
                type="submit" 
                :disabled="categoryForm.processing" 
                class="flex-1 py-2 px-4 bg-primary text-white rounded-lg font-bold hover:opacity-90 disabled:opacity-50"
              >
                Save
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Stock Adjustment Modal -->
      <div v-if="isStockModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-xs shadow-2xl animate-in zoom-in duration-200">
          <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Adjust Stock</h3>
            <button @click="isStockModalOpen = false" class="text-gray-400 hover:text-gray-600 outline-none"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
          </div>
          <div class="p-6 space-y-4">
            <div class="text-center py-2 px-4 bg-gray-50 rounded-xl mb-4">
              <p class="text-[10px] uppercase font-bold text-gray-400 tracking-widest">Current Stock</p>
              <p class="text-3xl font-black text-gray-900">{{ stockProduct?.stock }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Adjustment Amount</label>
              <div class="flex items-center gap-3">
                <button @click="stockAdjustment--" class="w-10 h-10 flex items-center justify-center bg-gray-100 rounded-lg hover:bg-gray-200 font-bold text-xl">-</button>
                <input v-model="stockAdjustment" type="number" class="flex-1 text-center py-2 border border-gray-200 rounded-lg font-bold outline-none focus:border-primary">
                <button @click="stockAdjustment++" class="w-10 h-10 flex items-center justify-center bg-gray-100 rounded-lg hover:bg-gray-200 font-bold text-xl">+</button>
              </div>
              <p class="text-[10px] text-gray-400 mt-2 text-center">Use positive number to add, negative to subtract.</p>
            </div>
            <button 
              @click="updateStock" 
              class="w-full py-3 bg-primary text-white rounded-xl font-bold hover:opacity-90 transition-opacity mt-4 shadow-lg shadow-primary/20"
            >
              Update Stock
            </button>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  products: Array,
  categories: Array,
});

// UI State
const isModalOpen = ref(false);
const isStockModalOpen = ref(false);
const isCategoryModalOpen = ref(false);
const editingProduct = ref(null);
const stockProduct = ref(null);
const stockAdjustment = ref(0);
const previewImage = ref(null);
const searchQuery = ref('');

const form = useForm({
  name: '',
  sku: '',
  price: 0,
  category_id: '',
  stock: 0,
  image: null,
});

const categoryForm = useForm({
  name: '',
});

const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);
};

const filteredProducts = computed(() => {
  if (!searchQuery.value) return props.products;
  const query = searchQuery.value.toLowerCase();
  return props.products.filter(p => 
    p.name.toLowerCase().includes(query) || 
    (p.sku && p.sku.toLowerCase().includes(query))
  );
});

const handleFileChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    if (file.size > 2 * 1024 * 1024) {
        alert('File is too large! Maximum 2MB.');
        return;
    }
    form.image = file;
    previewImage.value = URL.createObjectURL(file);
  }
};

const openModal = (product = null) => {
  if (product) {
    editingProduct.value = product;
    form.name = product.name;
    form.sku = product.sku || '';
    form.price = product.price;
    form.category_id = product.category_id;
    form.stock = product.stock;
    previewImage.value = product.image;
    form.errors = {};
  } else {
    editingProduct.value = null;
    form.reset();
    previewImage.value = null;
    form.errors = {};
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  form.reset();
};

const openCategoryModal = () => {
  categoryForm.reset();
  isCategoryModalOpen.value = true;
};

const submitForm = () => {
    if (editingProduct.value) {
        // multipart/form-data for uploads requires POST with _method spoofing
        router.post(route('products.update', editingProduct.value.id), {
            _method: 'put',
            ...form.data(),
        }, {
            onSuccess: () => closeModal(),
            forceFormData: true,
        });
    } else {
        form.post(route('products.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const submitCategoryForm = () => {
    categoryForm.post(route('categories.store'), {
        onSuccess: () => {
            isCategoryModalOpen.value = false;
            // Optionally, if new category was created inside product form, we could try to auto-select it here
            // but we'll wait for the server to sync props.categories first.
        }
    });
};

const deleteProduct = (product) => {
  if (confirm(`Are you sure you want to delete "${product.name}"?`)) {
    router.delete(route('products.destroy', product.id));
  }
};

const openStockModal = (product) => {
  stockProduct.value = product;
  stockAdjustment.value = 0;
  isStockModalOpen.value = true;
};

const updateStock = () => {
  router.post(route('products.adjust-stock', stockProduct.value.id), {
    adjustment: stockAdjustment.value,
  }, {
    onSuccess: () => (isStockModalOpen.value = false),
  });
};
</script>
