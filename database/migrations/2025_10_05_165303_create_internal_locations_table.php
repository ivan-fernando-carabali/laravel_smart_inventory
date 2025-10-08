<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('internalLocations', function (Blueprint $table) {
            $table->id(); // idUbicacionInt
            $table->string('row'); // fila
            $table->string('level'); // nivel
            $table->string('capacity'); // capacidad
            $table->unsignedBigInteger('Warehouse_id'); // idAlmacen
            $table->foreign('Warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('internal_locations');
    }
};
