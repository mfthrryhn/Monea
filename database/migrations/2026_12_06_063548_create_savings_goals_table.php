
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_goals', function (Blueprint $table) {
            $table->id();

            // Pemilik target tabungan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nama_target');
            $table->decimal('target_nominal', 15, 2);
            $table->decimal('terkumpul', 15, 2)->default(0);

            $table->date('tanggal_target')->nullable();

            $table->enum('status', [
                'aktif',
                'tercapai'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_goals');
    }
};
