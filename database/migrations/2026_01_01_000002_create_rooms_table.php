<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('number', 20);
            $table->string('type', 50);
            $table->unsignedBigInteger('price');
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->string('size', 30)->nullable();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['kosong', 'terisi'])->default('kosong')->index();
            $table->timestamps();

            $table->unique(['property_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
