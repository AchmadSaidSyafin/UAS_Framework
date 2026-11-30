<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('lease_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('amount');
            $table->date('issued_at');
            $table->date('due_date');
            $table->enum('status', ['belum_dibayar', 'menunggu_verifikasi', 'lunas', 'terlambat'])
                ->default('belum_dibayar')->index();
            $table->timestamps();

            // Mencegah tagihan ganda untuk bulan yang sama pada masa sewa yang sama
            $table->unique(['lease_id', 'month', 'year']);
            $table->index(['year', 'month']);
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
