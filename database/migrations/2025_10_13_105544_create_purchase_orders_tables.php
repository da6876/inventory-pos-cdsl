<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->dateTime('order_date')->useCurrent();
            $table->dateTime('received_date')->nullable();
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['draft', 'ordered', 'partially_received', 'received', 'cancelled'])->default('draft');
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->text('remarks')->nullable();
            $this->addAuditColumns($table);
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('ordered_qty');
            $table->integer('received_qty')->default(0);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 12, 2);
        });
    }

    private function addAuditColumns(Blueprint $table): void
    {
        $table->timestamp('create_date')->useCurrent();
        $table->unsignedBigInteger('create_by')->nullable();
        $table->timestamp('update_date')->nullable()->useCurrentOnUpdate();
        $table->unsignedBigInteger('update_by')->nullable();
    }
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders_tables');
    }
};
