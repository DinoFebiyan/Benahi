<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','diterima','ditolak','selesai','kadaluarsa') DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        //
    }
};
