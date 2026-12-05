<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->date('period_month');
            $table->decimal('opening_stock', 15, 4);
            $table->decimal('closing_stock', 15, 4);
            $table->timestamps();
            $table->unique(['product_id', 'period_month']);
            $table->index(['period_month', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
