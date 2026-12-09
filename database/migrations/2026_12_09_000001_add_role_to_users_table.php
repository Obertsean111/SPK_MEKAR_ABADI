<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up() {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('karyawan');
            });
            DB::table('users')->update(['role' => 'ppic']);
        }
    }
    public function down() {
        Schema::table('users', function (Blueprint $table) { $table->dropColumn('role'); });
    }
};
