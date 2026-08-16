<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['Manager', 'Storekeeper', 'Distributor'])
                    ->default('Distributor')
                    ->after('password');
            });
        }

        DB::table('users')->whereNull('role')->update(['role' => 'Manager']);
    }

    public function down(): void
    {
        //
    }
};
