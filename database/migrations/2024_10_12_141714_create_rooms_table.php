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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();
            $table->string('name')->unique();
            $table->string('room_no')->unique();
            $table->decimal('price',10,2);
            $table->enum('gender', ['female', 'male']);
            $table->integer('capacity');
            $table->text('facility');
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'booked', 'reserved'])->default('available');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
