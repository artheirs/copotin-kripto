<?php

use App\Support\Check;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul belanja dan transaksi: cart_items, checkouts, orders, order_items,
 * order_status_histories, payments, payment_webhook_logs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });
        Check::add('cart_items', 'ck_cart_items_1', 'quantity >= 1');

        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('payment_method', ['qris', 'cod']);
            $table->unsignedInteger('items_total');
            $table->unsignedInteger('shipping_total');
            $table->unsignedInteger('grand_total');
            $table->string('recipient_name', 100);
            $table->string('recipient_phone', 20);
            $table->text('shipping_address');
            $table->timestamps();
            $table->index(['buyer_id', 'created_at']);
        });
        Check::add('checkouts', 'ck_checkouts_1', 'grand_total = items_total + shipping_total');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkout_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('store_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('code', 30)->unique();
            $table->enum('status', ['menunggu_pembayaran', 'menunggu_konfirmasi', 'diproses', 'dikirim', 'diterima', 'selesai', 'bermasalah', 'dibatalkan']);
            $table->enum('payment_status', ['menunggu_pembayaran', 'lunas', 'kedaluwarsa', 'gagal', 'dikembalikan', 'cod_menunggu', 'cod_diterima', 'cod_gagal']);
            $table->unsignedInteger('items_total');
            $table->unsignedInteger('shipping_fee');
            $table->unsignedInteger('total');
            $table->string('courier', 50)->nullable();
            $table->string('tracking_number', 60)->nullable();
            $table->timestamp('confirm_deadline_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->timestamps();
            $table->index(['store_id', 'status']);
            $table->index(['status', 'confirm_deadline_at']);
            $table->index(['status', 'shipped_at']);
        });
        Check::add('orders', 'ck_orders_1', 'total = items_total + shipping_fee');

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('product_name', 150);
            $table->enum('condition_grade', ['bekas_sangat_baik', 'bekas_baik', 'bekas_cukup', 'perlu_perbaikan', 'rekondisi']);
            $table->unsignedInteger('unit_price');
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('subtotal');
        });
        Check::add('order_items', 'ck_order_items_1', 'quantity >= 1');
        Check::add('order_items', 'ck_order_items_2', 'subtotal = unit_price * quantity');

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->enum('actor_role', ['pembeli', 'penjual', 'admin', 'sistem']);
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['order_id', 'created_at']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkout_id')->unique()->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('gateway', 20)->default('mayar');
            $table->enum('status', ['menunggu_pembayaran', 'lunas', 'kedaluwarsa', 'gagal'])->default('menunggu_pembayaran');
            $table->unsignedInteger('amount');
            $table->string('gateway_payment_id', 64)->nullable()->unique();
            $table->string('gateway_transaction_id', 64)->nullable()->unique();
            $table->string('payment_url')->nullable();
            $table->dateTime('expires_at');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'expires_at']);
        });

        Schema::create('payment_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->string('event', 50);
            $table->string('gateway_ref', 64)->nullable()->index();
            $table->json('payload');
            $table->enum('result', ['diproses', 'duplikat', 'tidak_cocok', 'tidak_dikenal'])->nullable();
            $table->dateTime('received_at');
            $table->timestamp('processed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('checkouts');
        Schema::dropIfExists('cart_items');
    }
};
