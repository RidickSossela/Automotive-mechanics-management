<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('description', 255);
            $table->dateTime('startDateTime')->nullable();
            $table->dateTime('endDateTime')->nullable();
            $table->string('status', 50);
            $table->timestamps();
            $table->bigInteger('value')->default(0);
            $table->bigInteger('discount')->default(0);

            $table->foreignId('service_order_id')->nullable()->constrained('service_orders')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};