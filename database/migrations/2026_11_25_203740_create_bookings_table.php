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
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('excursion_id')->constrained();

            $t->string('customer_name');
            $t->string('customer_email');
            $t->string('customer_phone');
            $t->string('locale', 5)->default('en');

            $t->date('service_date');
            $t->unsignedTinyInteger('passengers');
            $t->string('pickup_location');
            $t->text('notes')->nullable();

            $t->unsignedInteger('total_mad');

            $t->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])
                ->default('pending');
            $t->text('admin_notes')->nullable();

            $t->timestamps();
            $t->index(['service_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
