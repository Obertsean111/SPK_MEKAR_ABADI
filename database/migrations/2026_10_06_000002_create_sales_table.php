<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('sales', function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->date('sale_date');$t->decimal('quantity',15,4);$t->timestamps();$t->index(['sale_date','product_id']);}); } public function down(): void {Schema::dropIfExists('sales');} };
