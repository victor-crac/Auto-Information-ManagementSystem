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
        Schema::create('companies', function (Blueprint $table) {

            $table->id();
            $table->string('auto_number')->unique();
            $table->string('name');
            $table->string('license_number')->nullable(); // UTB License
            $table->string('registration_number')->nullable(); // URSB Registration
            $table->string('email')->nullable();
            $table->string('website')->nullable();

            $table->string('contact_phone')->nullable();
            $table->text('physical_address')->nullable();

            $table->string('category')->nullable();
            // $table->string('district_name')->nullable();

            $table->date('membership_start_date')->nullable();
            $table->date('tourism_start_date')->nullable();
            $table->year('paid_up_year')->nullable();

            $table->text('additional_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
