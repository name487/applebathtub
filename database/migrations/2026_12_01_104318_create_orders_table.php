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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_status', 20)->default('unpaid')->index();

            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone', 20);
            $table->string('address');
            $table->string('city', 60);
            $table->string('state', 60);
            $table->string('pincode', 10);
            $table->string('gstin', 15)->nullable();
            $table->boolean('needs_installation')->default(false);
            $table->text('notes')->nullable();

            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->unsignedInteger('total');
            $table->unsignedInteger('refunded_amount')->default(0);

            $table->string('razorpay_order_id')->nullable()->unique();
            $table->string('razorpay_payment_id')->nullable()->unique();
            $table->timestamp('paid_at')->nullable();

            $table->string('shiprocket_order_id')->nullable();
            $table->string('shiprocket_shipment_id')->nullable()->index();
            $table->string('awb_code')->nullable()->index();
            $table->string('courier_name')->nullable();
            $table->string('shipping_status')->nullable();
            $table->string('tracking_url')->nullable();
            $table->string('label_url', 500)->nullable();
            $table->timestamp('pickup_scheduled_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
