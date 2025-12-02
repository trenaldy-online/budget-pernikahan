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
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel users
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->string('slug')->nullable();
        // Enum untuk tipe acara
        $table->enum('type', ['lamaran', 'pernikahan', 'lainnya']);
        $table->date('date')->nullable();
        $table->string('location')->nullable();
        $table->decimal('total_budget', 15, 2)->nullable(); // Angka desimal (uang)
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->softDeletes(); // Agar data tidak langsung hilang permanen saat dihapus
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
