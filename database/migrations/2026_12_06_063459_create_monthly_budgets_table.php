
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_budgets', function (Blueprint $table) {
            $table->id();

            // Pemilik anggaran
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            // Total uang yang tersedia pada bulan tersebut
            $table->decimal('total_uang', 15, 2);

            $table->string('status')->default('aktif');

            $table->timestamps();

            // Satu pengguna hanya memiliki satu anggaran per bulan
            $table->unique(['user_id', 'tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_budgets');
    }
};
