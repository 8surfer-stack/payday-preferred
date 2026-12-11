<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('amount_cents');
            $table->string('description')->default('');
        });
        Schema::create('allocation_rules', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->json('destinations');
        });
        Schema::create('transfer_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('income_id')->unique()->constrained('incomes');
            $table->unsignedInteger('total_cents');
            $table->json('entries');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_batches');
        Schema::dropIfExists('allocation_rules');
        Schema::dropIfExists('incomes');
    }
};
