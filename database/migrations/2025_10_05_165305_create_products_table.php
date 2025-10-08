<?php
// database/migrations/2025_09_21_000002_create_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // ID del producto
            $table->string('name'); // Nombre
            $table->string('lote'); // Número de lote
            $table->string('unit_measure'); // Unidad de medida
            $table->date('expiration_date')->nullable(); // Fecha de vencimiento
            $table->foreignId('category_id')->constrained('categories'); // Relación con categoría
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
