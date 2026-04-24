<template>
  <AuthenticatedLayout>
    <div class="p-6">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Category Management</h1>
          <p class="text-gray-500">Organize your products by grouping them into categories.</p>
        </div>
        <button 
          @click="openModal()"
          class="px-4 py-2 bg-primary text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          Add New Category
        </button>
      </div>

      <!-- Categories Table -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
              <th class="px-6 py-4 text-sm font-semibold text-gray-600">Name</th>
              <th class="px-6 py-4 text-sm font-semibold text-gray-600">Description</th>
              <th class="px-6 py-4 text-sm font-semibold text-gray-600">Products Count</th>
              <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 font-medium text-gray-900">{{ category.name }}</td>
              <td class="px-6 py-4 text-gray-500">{{ category.description || '-' }}</td>
              <td class="px-6 py-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ category.products_count }} products
                </span>
              </td>
              <td class="px-6 py-4 text-right space-x-3">
                <button @click="openModal(category)" class="text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                <button @click="deleteCategory(category)" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
              </td>
            </tr>
            <tr v-if="categories.length === 0">
              <td colspan="4" class="px-6 py-12 text-center text-gray-500">No categories found. Start by adding one!</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Modal -->
      <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
          <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">{{ editingCategory ? 'Edit Category' : 'Create Category' }}</h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          
          <form @submit.prevent="submitForm" class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
              <input 
                v-model="form.name" 
                type="text" 
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                placeholder="e.g. Drinks, Food, Snacks"
              >
              <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name }}</p>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
              <textarea 
                v-model="form.description" 
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                placeholder="Add a brief description..."
              ></textarea>
            </div>
            
            <div class="flex gap-4 pt-4">
              <button 
                type="button"
                @click="closeModal"
                class="flex-1 py-2 px-4 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-100"
              >
                Cancel
              </button>
              <button 
                type="submit"
                :disabled="form.processing"
                class="flex-1 py-2 px-4 bg-primary text-white rounded-lg font-bold hover:opacity-90 disabled:opacity-50"
              >
                {{ editingCategory ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  categories: Array,
  errors: Object
});

const isModalOpen = ref(false);
const editingCategory = ref(null);

const form = useForm({
  name: '',
  description: '',
});

const openModal = (category = null) => {
  if (category) {
    editingCategory.value = category;
    form.name = category.name;
    form.description = category.description;
  } else {
    editingCategory.value = null;
    form.reset();
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  form.reset();
};

const submitForm = () => {
  if (editingCategory.value) {
    form.put(route('categories.update', editingCategory.value.id), {
      onSuccess: () => closeModal(),
    });
  } else {
    form.post(route('categories.store'), {
      onSuccess: () => closeModal(),
    });
  }
};

const deleteCategory = (category) => {
  if (confirm(`Are you sure you want to delete "${category.name}"?`)) {
    form.delete(route('categories.destroy', category.id), {
      onError: (err) => {
        if (err.message) alert(err.message);
      }
    });
  }
};
</script>
