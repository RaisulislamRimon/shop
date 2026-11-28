<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Trust accounts that existed before email verification was introduced so
     * nobody is locked out. New registrations must verify their address.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Deliberately left blank: un-verifying every account on rollback
        // would lock existing customers out of checkout.
    }
};
