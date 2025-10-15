<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryManagementTables extends Migration
{
    public function up(): void
    {
        // -----------------------------
        // SUPPLIERS
        // -----------------------------
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // SUPPLIER DOCUMENTS
        // -----------------------------
        Schema::create('supplier_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->string('document_type');
            $table->string('document_url');
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // CATEGORIES & SUBCATEGORIES
        // -----------------------------
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $this->addAuditColumns($table);
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // BRANDS & PRODUCT TYPES
        // -----------------------------
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('logo_url')->nullable();
            $table->boolean('is_active')->default(true);
            $this->addAuditColumns($table);
        });

        Schema::create('product_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // PRODUCTS
        // -----------------------------
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('sku')->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->foreignId('product_type_id')->nullable()->constrained('product_types')->nullOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('subcategories')->nullOnDelete();
            $table->decimal('price', 10, 2);
            $table->decimal('cost', 10, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->boolean('is_active')->default(true);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // PRODUCT CATEGORIES (Pivot)
        // -----------------------------
        Schema::create('product_categories', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->primary(['product_id', 'category_id']);
        });

        // -----------------------------
        // WAREHOUSES
        // -----------------------------
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('location')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // PRODUCT INVENTORY
        // -----------------------------
        Schema::create('product_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            for ($i = 1; $i <= 6; $i++) {
                $table->decimal("price{$i}", 10, 2)->nullable();
            }
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unique(['product_id', 'warehouse_id']);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // STOCK MOVEMENTS
        // -----------------------------
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->enum('movement_type', ['in', 'out', 'return']);
            $table->integer('quantity');
            $table->string('reason')->nullable();
            $table->enum('reference_type', ['purchase', 'sale', 'return', 'manual'])->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamp('moved_at')->useCurrent();
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // POS
        // -----------------------------
        Schema::create('pos_terminals', function (Blueprint $table) {
            $table->id();
            $table->string('location');
            $table->text('description')->nullable();
            $this->addAuditColumns($table);
        });

        Schema::create('pos_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('terminal_id')->constrained('pos_terminals')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('sale_datetime')->useCurrent();
            $table->decimal('total_amount', 10, 2);
            $table->enum('payment_method', ['cash', 'card', 'mobile']);
            $this->addAuditColumns($table);
        });

        Schema::create('pos_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('pos_sales')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // ORDERS
        // -----------------------------
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('order_date')->useCurrent();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->text('shipping_address')->nullable();
            $this->addAuditColumns($table);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // PROMO CODES
        // -----------------------------
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->enum('discount_type', ['percentage', 'fixed', 'bogo']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->decimal('max_discount', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('usage_count')->default(0);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $this->addAuditColumns($table);
        });

        Schema::create('promo_code_products', function (Blueprint $table) {
            $table->foreignId('promo_id')->constrained('promo_codes')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->primary(['promo_id', 'product_id']);
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // CART
        // -----------------------------
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $this->addAuditColumns($table);
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('cart')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $this->addAuditColumns($table);
        });

        // -----------------------------
        // PROMO CODE USAGE
        // -----------------------------
        Schema::create('promo_code_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_id')->constrained('promo_codes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $this->addAuditColumns($table);
        });
    }

    public function down(): void
    {
        $tables = [
            'promo_code_usage', 'promo_code_products', 'promo_codes',
            'cart_items', 'cart',
            'order_items', 'orders',
            'pos_sale_items', 'pos_sales', 'pos_terminals',
            'stock_movements', 'product_inventory', 'warehouses',
            'product_categories', 'products',
            'subcategories', 'categories',
            'product_types', 'brands',
            'supplier_documents', 'suppliers',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }

    /**
     * Helper: Add consistent audit columns.
     */
    private function addAuditColumns(Blueprint $table): void
    {
        $table->timestamp('create_date')->useCurrent();
        $table->unsignedBigInteger('create_by')->nullable();
        $table->timestamp('update_date')->nullable()->useCurrentOnUpdate();
        $table->unsignedBigInteger('update_by')->nullable();
    }
}
