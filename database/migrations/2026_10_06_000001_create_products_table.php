<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('products', function(Blueprint $t){$t->id();$t->string('code')->unique();$t->string('name');$t->decimal('price',15,4);$t->decimal('opening_stock',15,4)->default(0);$t->decimal('closing_stock',15,4)->default(0);$t->timestamps();}); } public function down(): void {Schema::dropIfExists('products');} };
