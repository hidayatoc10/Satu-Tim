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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi_singkat');
            $table->date('waktu_pelaksanaan');
            $table->integer('kapasitas_tim');
            $table->text('informasi_tambahan')->nullable();
            $table->enum('jenis', ['Kompetisi', 'Riset', 'Proyek']);
            $table->enum('bidang', ['Pendidikan', 'Sains', 'Teknologi', 'Bahasa', 'Sosial', 'Ekonomi']);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
