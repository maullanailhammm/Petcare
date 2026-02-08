<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Isi uuid yang masih NULL dan pastikan status tidak NULL
        $pets = DB::table('pets')->whereNull('uuid')->get();

        foreach ($pets as $pet) {
            DB::table('pets')->where('id', $pet->id)->update([
                'uuid'   => (string) Str::uuid(),
                'status' => $pet->status ?? 'pending',
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback data
    }
};
