<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->select('id', 'email')
            ->orderBy('id')
            ->get()
            ->each(function (object $user): void {
                $normalized = Str::lower(trim((string) $user->email));

                if ($normalized === $user->email) {
                    return;
                }

                $alreadyTaken = DB::table('users')
                    ->where('email', $normalized)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if (! $alreadyTaken) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['email' => $normalized]);
                }
            });
    }

    public function down(): void
    {
        // Lowercasing emails is not reversible.
    }
};
