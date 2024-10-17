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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('id_type');
            $table->string('id_no');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('no_of_guests');
            $table->string('discount')->nullable();
            $table->decimal('amount_paid',10,2)->default(0.00);
            $table->string('txref')->unique()->nullable();
            $table->enum('status', ['booked', 'reserved']);
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
            $table->enum('booked_status', ['checked-in','checked-out', 'cancelled', 'pending'])->default('pending');
            $table->timestamps();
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
