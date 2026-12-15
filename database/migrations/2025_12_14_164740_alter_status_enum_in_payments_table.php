<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            $this->dropStatusCheckConstraints();

            DB::statement("UPDATE payments SET status = 'cod' WHERE status NOT IN ('paid', 'cod')");
            DB::statement('ALTER TABLE payments ALTER COLUMN status TYPE VARCHAR(255)');
            DB::statement("ALTER TABLE payments ALTER COLUMN status SET DEFAULT 'cod'");
            DB::statement('ALTER TABLE payments ALTER COLUMN status SET NOT NULL');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_status_check CHECK (status IN ('paid', 'cod'))");

            return;
        }

        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('paid','cod') NOT NULL DEFAULT 'cod'");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            $this->dropStatusCheckConstraints();

            DB::statement("UPDATE payments SET status = 'pending' WHERE status NOT IN ('pending', 'paid', 'failed')");
            DB::statement('ALTER TABLE payments ALTER COLUMN status TYPE VARCHAR(255)');
            DB::statement("ALTER TABLE payments ALTER COLUMN status SET DEFAULT 'pending'");
            DB::statement('ALTER TABLE payments ALTER COLUMN status SET NOT NULL');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_status_check CHECK (status IN ('pending', 'paid', 'failed'))");

            return;
        }

        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending'");
    }

    private function dropStatusCheckConstraints(): void
    {
        $constraints = DB::select(
            "SELECT c.conname AS name
             FROM pg_constraint c
             JOIN pg_class t ON t.oid = c.conrelid
             JOIN pg_namespace n ON n.oid = t.relnamespace
             WHERE c.contype = 'c'
               AND t.relname = ?
               AND n.nspname = current_schema()
               AND pg_get_constraintdef(c.oid) ILIKE '%status%'",
            ['payments']
        );

        foreach ($constraints as $constraint) {
            DB::statement(sprintf('ALTER TABLE "payments" DROP CONSTRAINT IF EXISTS "%s"', $constraint->name));
        }
    }
};
