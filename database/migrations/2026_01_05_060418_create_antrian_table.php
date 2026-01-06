<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // /**
    //  * Run the migrations.
    //  */
    // public function up(): void
    // {
    //     Schema::create('antrians', function (Blueprint $table) {
    //         $table->id();
    //         $table->string('nomor_antrian', 10)->unique(); // B-001
    //         $table->enum('status', ['menunggu', 'dipanggil', 'selesai'])->default('menunggu');
    //         $table->timestamps();
    //     });
    // }

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     Schema::dropIfExists('antrians');
    // }
    public function up(): void
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrian', 10);
            $table->date('tanggal')->default(now()->toDateString());
            $table->enum('status', ['menunggu', 'dipanggil', 'selesai'])
                ->default('menunggu');
            $table->timestamps();

            $table->unique(['nomor_antrian', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
