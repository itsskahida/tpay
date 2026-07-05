<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('nisn'); // NISN santri
            $table->foreignId('category_id')->constrained('payment_categories')->cascadeOnDelete();
            $table->tinyInteger('month')->nullable(); // 1-12 untuk SPP
            $table->smallInteger('year')->nullable(); // tahun ajaran
            $table->bigInteger('amount'); 
            $table->enum('status', ['pending','paid'])->default('pending');
            $table->enum('payment_method', ['bank','cash'])->nullable(); // metode bayar
            $table->timestamp('paid_at')->nullable(); // tanggal bayar
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};