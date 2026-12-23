<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Trigger pengembalian kini ikut memperbarui kolom alat.kondisi
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stok_kembali');
        DB::unprepared("
            CREATE TRIGGER trg_stok_kembali AFTER INSERT ON detail_pengembalian
            FOR EACH ROW
            BEGIN
                UPDATE alat SET
                    jumlah_baik = jumlah_baik
                        - IF(NEW.kondisi_awal = 'baik', NEW.jumlah_dikembalikan, 0)
                        + IF(NEW.kondisi_alat = 'baik', NEW.jumlah_dikembalikan, 0),
                    jumlah_rusak_ringan = jumlah_rusak_ringan
                        - IF(NEW.kondisi_awal = 'rusak_ringan', NEW.jumlah_dikembalikan, 0)
                        + IF(NEW.kondisi_alat = 'rusak_ringan', NEW.jumlah_dikembalikan, 0),
                    jumlah_rusak_berat = jumlah_rusak_berat
                        - IF(NEW.kondisi_awal = 'rusak_berat', NEW.jumlah_dikembalikan, 0)
                        + IF(NEW.kondisi_alat = 'rusak_berat', NEW.jumlah_dikembalikan, 0),
                    jumlah_total = jumlah_total - IF(NEW.kondisi_alat = 'hilang', NEW.jumlah_dikembalikan, 0),
                    stok_tersedia = stok_tersedia + IF(NEW.kondisi_alat = 'hilang', 0, NEW.jumlah_dikembalikan)
                WHERE id_alat = NEW.id_alat;

                UPDATE alat SET kondisi = CASE
                    WHEN jumlah_baik >= jumlah_rusak_ringan AND jumlah_baik >= jumlah_rusak_berat THEN 'baik'
                    WHEN jumlah_rusak_ringan >= jumlah_rusak_berat THEN 'rusak_ringan'
                    ELSE 'rusak_berat' END
                WHERE id_alat = NEW.id_alat;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stok_kembali');
    }
};
