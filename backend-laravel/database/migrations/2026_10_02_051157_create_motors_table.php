<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();

            $table->string('brand');
            $table->string('name');
            $table->string('slug')->unique();

            $table->integer('cc');
            $table->string('transmission');
            $table->integer('capacity');

            $table->unsignedInteger('price_per_day');

            $table->string('image')->nullable();

            $table->text('description')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};