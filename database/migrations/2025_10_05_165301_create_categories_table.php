<?php
// database/migrations/2025_09_21_000001_create_categories_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // ID de categoría
            $table->string('name'); // Nombre de la categoría
            $table->timestamps(); // created_at y updated_at
        });
    }
    public function down(): void {
        Schema::dropIfExists('categories');
    }
};
