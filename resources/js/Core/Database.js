import Dexie from 'dexie';

class XabposDatabase extends Dexie {
  constructor() {
    super('xabpos');

    // Define database schema
    this.version(1).stores({
      products: '++id, name, price, category_id, sku, image, stock',
      categories: '++id, name, description',
      carts: '++id, product_id, quantity, price, added_at',
      orders: '++id, local_id, total_amount, created_at, status',
      orderItems: '++id, order_id, product_id, quantity, price',
      pending_transactions: '++id, transaction_data, status, created_at'
    });

    // Initialize tables
    this.products = this.table('products');
    this.categories = this.table('categories');
    this.carts = this.table('carts');
    this.pending_transactions = this.table('pending_transactions');
  }

  // Helper methods for products
  async addProduct(product) {
    return await this.products.add(product);
  }

  async getProducts() {
    return await this.products.toArray();
  }

  async updateProduct(id, changes) {
    return await this.products.update(id, changes);
  }

  async deleteProduct(id) {
    return await this.products.delete(id);
  }

  // Helper methods for categories
  async addCategory(category) {
    return await this.categories.add(category);
  }

  async getCategories() {
    return await this.categories.toArray();
  }

  // Helper methods for carts
  async addToCart(item) {
    return await this.carts.add(item);
  }

  async getCartItems() {
    return await this.carts.orderBy('added_at').reverse().toArray();
  }

  async updateCartItem(id, changes) {
    return await this.carts.update(id, changes);
  }

  async deleteCartItem(id) {
    return await this.carts.delete(id);
  }

  async clearCart() {
    return await this.carts.clear();
  }

  // Helper methods for pending transactions
  async addPendingTransaction(transaction) {
    return await this.pending_transactions.add(transaction);
  }

  async getPendingTransactions() {
    return await this.pending_transactions.toArray();
  }

  async updatePendingTransactionStatus(id, status) {
    return await this.pending_transactions.update(id, { status });
  }
}

// Export a singleton instance
const db = new XabposDatabase();
export default db;