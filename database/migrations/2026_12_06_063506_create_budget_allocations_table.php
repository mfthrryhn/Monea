
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_allocations', function (Blueprint $table) {
            $table->id();

            // Terhubung ke anggaran bulanan
            $table->foreignId('monthly_budget_id')
                ->constrained()
                ->cascadeOnDelete();

            // Terhubung ke kategori dompet
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            // Jumlah uang yang dialokasikan
            $table->decimal('jumlah_alokasi', 15, 2);

            // Saldo yang masih tersedia
            $table->decimal('saldo', 15, 2);

            $table->timestamps();

            // Satu kategori hanya sekali dalam satu anggaran
            $table->unique(['monthly_budget_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_allocations');
    }
};
