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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            
            $table->string('certificate_number')->unique();
            $table->uuid('uuid')->unique(); // Public-facing non-guessable ID
            
            $table->string('file_path'); // Path to PDF in storage
            $table->date('issued_on');
            $table->date('expires_on');

            $table->enum('status', ['valid', 'expired', 'revoked'])->default('valid');
            $table->unsignedInteger('version')->default(1);

            $table->foreignId('generated_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
