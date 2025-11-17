<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permit_batches', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['gorilla']);
            $table->unsignedInteger('total_quantity');
            $table->unsignedInteger('remaining_quantity');
            $table->text('notes')->nullable();
            $table->date('valid_from');
            $table->date('valid_until');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('max_per_member')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permit_batches');
    }
};
