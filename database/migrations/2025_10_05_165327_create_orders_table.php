<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // idPedido
            $table->string('status'); // estado
            $table->unsignedBigInteger('Supplier_id'); // idProveedor
            $table->unsignedBigInteger('User_id'); // idUsuario
            $table->foreign('Supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
            $table->foreign('User_id')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
