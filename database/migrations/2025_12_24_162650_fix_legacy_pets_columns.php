<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1) Swap uuid <-> name jika uuid masih NULL atau terlalu pendek
        DB::statement(<<<SQL
    UPDATE pets
    SET
      uuid = (@tmp := uuid),
      uuid = name,
      name = @tmp
    WHERE uuid IS NULL OR CHAR_LENGTH(uuid) < 10;
    SQL);

        // 2) Swap species <-> service jika species berisi nama service
        DB::statement(<<<SQL
    UPDATE pets
    SET
      species = (@tmp := species),
      species = service,
      service = @tmp
    WHERE species IN ('grooming','vaccination','checkup','treatment');
    SQL);

        // 3) Set price berdasarkan service jika price 0 atau NULL
        DB::statement(<<<SQL
    UPDATE pets
    SET price =
      CASE service
        WHEN 'grooming' THEN 45000
        WHEN 'vaccination' THEN 80000
        WHEN 'checkup' THEN 60000
        WHEN 'treatment' THEN 70000
        ELSE price
      END
    WHERE price = 0 OR price IS NULL;
    SQL);

        // 4) Normalisasi owner_name kosong jadi 'UNKNOWN'
        DB::statement(<<<SQL
    UPDATE pets
    SET owner_name = 'UNKNOWN'
    WHERE owner_name IS NULL OR owner_name = '';
    SQL);

        // 5) Reset uuid yang masih NULL/kosong dengan UUID baru
        DB::statement(<<<SQL
    UPDATE pets
    SET uuid = UUID()
    WHERE uuid IS NULL OR uuid = '';
    SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada rollback pasti untuk data yang sudah diperbaiki
    }
};
