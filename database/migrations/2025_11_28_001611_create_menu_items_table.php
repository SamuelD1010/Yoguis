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
        Schema::create('menu_items', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('menu_category_id');
    $table->string('name');
    $table->text('description')->nullable();
    $table->integer('price'); // en centavos o unidad monetaria
    $table->string('image')->nullable();
    $table->foreign('menu_category_id')->references('id')->on('menu_categories')->onDelete('cascade');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
