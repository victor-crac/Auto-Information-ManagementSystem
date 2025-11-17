<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permit_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('quantity');
            $table->string('preferred_sector');
            $table->date('preferred_date');
            $table->text('notes')->nullable();
            $table->enum('status', ['booked', 'cancelled'])->default('booked');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permit_bookings');
    }
};
