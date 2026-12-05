<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('criteria') && !Schema::hasTable('criterias')) {
            Schema::rename('criteria', 'criterias');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('criterias') && !Schema::hasTable('criteria')) {
            Schema::rename('criterias', 'criteria');
        }
    }
};
