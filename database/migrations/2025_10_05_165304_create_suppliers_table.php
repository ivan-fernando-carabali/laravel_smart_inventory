<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id(); // idProveedor
            $table->string('name'); // nombre
            $table->string('phone')->nullable(); // teléfono
            $table->string('address')->nullable(); // dirección
            $table->string('email')->nullable(); // correo
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('suppliers');
    }
};
