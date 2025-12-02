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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        // Relasi: 1 pengeluaran milik 1 event & 1 kategori
        $table->foreignId('event_id')->constrained()->onDelete('cascade');
        $table->foreignId('category_id')->nullable()->constrained('expense_categories')->onDelete('set null');
        
        $table->string('title');
        $table->decimal('planned_amount', 15, 2)->default(0);
        $table->decimal('actual_amount', 15, 2)->default(0);
        
        $table->enum('payment_status', ['rencana', 'dp', 'lunas', 'batal'])->default('rencana');
        $table->string('vendor_name')->nullable();
        $table->text('notes')->nullable();
        
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
