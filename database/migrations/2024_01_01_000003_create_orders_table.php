<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->text('address')->nullable();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->decimal('qty', 8, 1)->default(1);
            $table->unsignedInteger('unit_price');
            $table->unsignedBigInteger('total');
            $table->string('status', 20)->default('menunggu');
            $table->boolean('paid')->default(false);
            $table->text('notes')->nullable();
            $table->string('source', 10)->default('admin'); // admin | online
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
