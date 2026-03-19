<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->text('observation')->nullable();
            
            // Dates
            $table->date('scheduledDate')->nullable();
            $table->date('getReadyDate')->nullable(); // Estimated completion
            $table->date('checkoutDate')->nullable(); // Final completion/checkout

            $table->string('status', 50)->default('Pending');
            $table->bigInteger('value');
            $table->bigInteger('discount');
            
            // Foreign Keys
            $table->foreignId('customer_id')->constrained('customers')->onDelete('restrict');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('restrict');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};