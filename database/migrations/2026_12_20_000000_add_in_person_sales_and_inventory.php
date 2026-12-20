<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('type', 20)->default('online')->after('status');
            $table->unsignedBigInteger('admin_id')->nullable()->after('type');
            $table->text('note')->nullable()->after('address');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('send_method_id')->nullable()->change();
            $table->string('state', 255)->nullable()->change();
            $table->string('city', 255)->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('postal_code', 15)->nullable()->change();
        });

        Schema::table('sub_products', function (Blueprint $table) {
            $table->bigInteger('count')->nullable()->after('discount');
        });

        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('sub_product_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('type', 20);
            $table->integer('quantity');
            $table->bigInteger('stock_before')->nullable();
            $table->bigInteger('stock_after')->nullable();
            $table->string('reason', 50)->default('manual_adjust');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'created_at']);
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('sub_product_id')->references('id')->on('sub_products');
            $table->foreign('order_id')->references('id')->on('orders');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');

        Schema::table('sub_products', function (Blueprint $table) {
            $table->dropColumn('count');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['type', 'admin_id', 'note']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('send_method_id')->nullable(false)->change();
            $table->string('state', 255)->nullable(false)->change();
            $table->string('city', 255)->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->string('postal_code', 15)->nullable(false)->change();
        });
    }
};
