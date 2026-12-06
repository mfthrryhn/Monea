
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

            // Pemilik transaksi
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Pengeluaran menggunakan dompet asal
            $table->foreignId('from_allocation_id')
                ->nullable()
                ->constrained('budget_allocations')
                ->nullOnDelete();

            // Pemasukan atau transfer menggunakan dompet tujuan
            $table->foreignId('to_allocation_id')
                ->nullable()
                ->constrained('budget_allocations')
                ->nullOnDelete();

            // pemasukan, pengeluaran, atau transfer
            $table->enum('jenis', [
                'pemasukan',
                'pengeluaran',
                'transfer'
            ]);

            $table->decimal('nominal', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
