<?php
// app/helpers/Helper.php

class Helper {
    /**
     * Sanitasi input untuk mencegah XSS / trim spasi
     */
    public static function sanitize($value) {
        if (is_array($value)) {
            return array_map([self::class, 'sanitize'], $value);
        }
        return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Normalisasi nama agar huruf pertama tiap kata kapital
     * Contoh: "budi santoso" -> "Budi Santoso"
     */
    public static function normalizeNama($nama) {
        $nama = self::sanitize($nama);
        return ucwords(strtolower($nama));
    }

    /**
     * Normalisasi/format nomor HP
     * - menghapus spasi/dash/kurung
     * - jika berawalan 0 -> ganti ke 62
     * - hasil selalu diawali tanda +
     * Contoh: 08123456789 -> +628123456789
     */
    public static function normalizeHp($no) {
        $no = preg_replace('/[^0-9]/', '', (string)$no);
        if ($no === '') return '';
        if (substr($no, 0, 1) === '0') {
            $no = '62' . substr($no, 1);
        }
        return '+' . $no;
    }

    /**
     * Normalisasi email ke huruf kecil semua
     */
    public static function normalizeEmail($email) {
        $email = self::sanitize($email);
        return strtolower($email);
    }

    /**
     * Hapus format rupiah -> angka (integer)
     * Contoh: "Rp 1.000.000" -> 1000000
     */
    public static function hapusFormatRupiah($val) {
        $clean = str_replace(['Rp','rp','.',',',' '], '', $val);
        return is_numeric($clean) ? (int)$clean : 0;
    }

    /**
     * Format rupiah untuk tampilan
     */
    public static function formatRupiah($angka) {
        return 'Rp ' . number_format((int)$angka, 0, ',', '.');
    }
}
