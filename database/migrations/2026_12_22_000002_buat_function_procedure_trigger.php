<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->down();

        // FUNCTION: denda Rp5.000 per hari terlambat
        DB::unprepared("
            CREATE FUNCTION fn_hitung_denda(p_rencana DATE, p_kembali DATE)
            RETURNS INT DETERMINISTIC
            RETURN GREATEST(DATEDIFF(p_kembali, p_rencana), 0) * 5000
        ");

        // STORED PROCEDURE: serah terima alat (COMMIT / ROLLBACK)
        DB::unprepared("
            CREATE PROCEDURE sp_serahkan_alat(IN p_id INT)
            BEGIN
                DECLARE v_status VARCHAR(20);
                DECLARE v_kurang INT DEFAULT 0;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                START TRANSACTION;

                SELECT status INTO v_status FROM peminjaman WHERE id_peminjaman = p_id FOR UPDATE;
                IF v_status IS NULL OR v_status <> 'disetujui' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Status peminjaman bukan disetujui';
                END IF;

                SELECT COUNT(*) INTO v_kurang FROM (
                    SELECT d.id_alat, d.kondisi_pinjam, SUM(d.jumlah) AS minta
                    FROM detail_peminjaman d WHERE d.id_peminjaman = p_id
                    GROUP BY d.id_alat, d.kondisi_pinjam
                ) x
                JOIN alat a ON a.id_alat = x.id_alat
                WHERE x.minta > (
                    CASE x.kondisi_pinjam
                        WHEN 'baik' THEN a.jumlah_baik
                        WHEN 'rusak_ringan' THEN a.jumlah_rusak_ringan
                        ELSE a.jumlah_rusak_berat
                    END
                    - (SELECT COALESCE(SUM(d2.jumlah), 0) FROM detail_peminjaman d2
                       JOIN peminjaman p2 ON p2.id_peminjaman = d2.id_peminjaman
                       WHERE p2.status = 'dipinjam' AND d2.id_alat = x.id_alat
                         AND d2.kondisi_pinjam = x.kondisi_pinjam)
                );
                IF v_kurang > 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok alat tidak mencukupi';
                END IF;

                UPDATE peminjaman SET status = 'dipinjam' WHERE id_peminjaman = p_id;
                COMMIT;
            END
        ");

        // TRIGGER 1: stok berkurang saat status menjadi dipinjam
        DB::unprepared("
            CREATE TRIGGER trg_stok_keluar AFTER UPDATE ON peminjaman
            FOR EACH ROW
            BEGIN
                IF OLD.status <> 'dipinjam' AND NEW.status = 'dipinjam' THEN
                    UPDATE alat SET stok_tersedia = stok_tersedia - (
                        SELECT SUM(jumlah) FROM detail_peminjaman
                        WHERE id_peminjaman = NEW.id_peminjaman AND id_alat = alat.id_alat)
                    WHERE id_alat IN (
                        SELECT id_alat FROM detail_peminjaman WHERE id_peminjaman = NEW.id_peminjaman);
                END IF;
            END
        ");

        // TRIGGER 2: stok & jumlah per kondisi diperbarui saat alat kembali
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
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP FUNCTION IF EXISTS fn_hitung_denda');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_serahkan_alat');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stok_keluar');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stok_kembali');
    }
};
