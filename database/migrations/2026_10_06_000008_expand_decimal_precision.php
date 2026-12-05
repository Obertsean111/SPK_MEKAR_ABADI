<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: expand all project numeric columns that previously used
        // DECIMAL(...,2) to DECIMAL(...,4) without requiring Doctrine DBAL.
        DB::statement("ALTER TABLE products MODIFY price DECIMAL(15,4) NOT NULL");
        DB::statement("ALTER TABLE products MODIFY opening_stock DECIMAL(15,4) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products MODIFY closing_stock DECIMAL(15,4) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales MODIFY quantity DECIMAL(15,4) NOT NULL");
        DB::statement("ALTER TABLE stocks MODIFY opening_stock DECIMAL(15,4) NOT NULL");
        DB::statement("ALTER TABLE stocks MODIFY closing_stock DECIMAL(15,4) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products MODIFY price DECIMAL(15,2) NOT NULL");
        DB::statement("ALTER TABLE products MODIFY opening_stock DECIMAL(15,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products MODIFY closing_stock DECIMAL(15,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales MODIFY quantity DECIMAL(15,2) NOT NULL");
        DB::statement("ALTER TABLE stocks MODIFY opening_stock DECIMAL(15,2) NOT NULL");
        DB::statement("ALTER TABLE stocks MODIFY closing_stock DECIMAL(15,2) NOT NULL");
    }
};
