<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Helpers
{
    /**
     * Meng-escape karakter wildcard SQL LIKE (%, _, \) agar pencarian aman.
     */
    public static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    /**
     * Memformat tanggal ke Bahasa Indonesia yang mudah dibaca.
     */
    public static function tanggalIndonesia(?CarbonInterface $tanggal, bool $denganWaktu = false): string
    {
        if (! $tanggal) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $lokal = $tanggal->timezone('Asia/Jakarta');
        $teks = $lokal->day.' '.($bulan[$lokal->month] ?? $lokal->format('M')).' '.$lokal->year;

        if ($denganWaktu) {
            $teks .= ' '.$lokal->format('H:i').' WIB';
        }

        return $teks;
    }

    /**
     * Mengekstrak ID video YouTube (11 karakter) dari berbagai format URL atau ID langsung.
     */
    public static function ekstrakYoutubeId(?string $input): ?string
    {
        if (! $input) {
            return null;
        }

        $trimmed = trim($input);

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $trimmed) === 1) {
            return $trimmed;
        }

        $parsed = parse_url($trimmed);
        if (! is_array($parsed) || empty($parsed['host'])) {
            return null;
        }

        $host = strtolower($parsed['host']);
        $host = preg_replace('/^www\./', '', $host);

        if ($host === 'youtu.be') {
            $segmen = trim($parsed['path'] ?? '', '/');
            $kandidat = explode('/', $segmen)[0] ?? '';

            return preg_match('/^[A-Za-z0-9_-]{11}$/', $kandidat) === 1 ? $kandidat : null;
        }

        if (in_array($host, ['youtube.com', 'm.youtube.com', 'youtube-nocookie.com'], true)) {
            if (! empty($parsed['query'])) {
                parse_str($parsed['query'], $query);
                if (! empty($query['v']) && preg_match('/^[A-Za-z0-9_-]{11}$/', (string) $query['v']) === 1) {
                    return (string) $query['v'];
                }
            }

            $path = trim($parsed['path'] ?? '', '/');
            if (preg_match('#^(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})(?:[/?].*)?$#', $path, $matches) === 1) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Memecah teks biasa menjadi daftar paragraf bersih tanpa merender HTML mentah.
     *
     * @return list<string>
     */
    public static function pecahParagraf(?string $teks): array
    {
        if (! $teks) {
            return [];
        }

        $normal = str_replace(["\r\n", "\r"], "\n", trim($teks));
        $bagian = preg_split("/\n{2,}/", $normal) ?: [];

        return array_values(array_filter(array_map('trim', $bagian), fn (string $p): bool => $p !== ''));
    }

    /**
     * Memecah teks misi menjadi daftar baris.
     *
     * @return list<string>
     */
    public static function pecahBaris(?string $teks): array
    {
        if (! $teks) {
            return [];
        }

        $normal = str_replace(["\r\n", "\r"], "\n", trim($teks));
        $baris = explode("\n", $normal);

        return array_values(array_filter(array_map('trim', $baris), fn (string $b): bool => $b !== ''));
    }

    /**
     * Membersihkan nama file unduhan dari karakter kontrol dan pemisah direktori.
     */
    public static function bersihkanNamaUnduhan(string $nama): string
    {
        $bersih = preg_replace('/[\x00-\x1F\x7F\/\\\\]+/', '_', $nama) ?? 'berkas';
        $bersih = trim($bersih, '. ');

        return $bersih !== '' ? $bersih : 'berkas';
    }

    /**
     * Mengklasifikasikan kolom kontak/link lowongan BKK agar aman dirender.
     *
     * @return array{type: string, href: ?string, label: string}
     */
    public static function formatKontakAtauLink(?string $kontak): array
    {
        $nilai = trim((string) $kontak);
        if ($nilai === '') {
            return ['type' => 'empty', 'href' => null, 'label' => '-'];
        }

        if (preg_match('#^https?://#i', $nilai) === 1 && filter_var($nilai, FILTER_VALIDATE_URL)) {
            return ['type' => 'url', 'href' => $nilai, 'label' => $nilai];
        }

        if (filter_var($nilai, FILTER_VALIDATE_EMAIL)) {
            return ['type' => 'email', 'href' => 'mailto:'.$nilai, 'label' => $nilai];
        }

        return ['type' => 'text', 'href' => null, 'label' => $nilai];
    }

    /**
     * Memvalidasi kolom sort berdasarkan whitelist agar aman dari SQL Injection.
     *
     * @param  list<string>  $allowedColumns
     * @return array{column: string, direction: string}
     */
    public static function sanitizeSort(?string $column, ?string $direction, array $allowedColumns, string $defaultColumn = 'id', string $defaultDirection = 'desc'): array
    {
        $col = in_array($column, $allowedColumns, true) ? $column : $defaultColumn;
        $dir = strtolower((string) $direction) === 'asc' ? 'asc' : (strtolower((string) $direction) === 'desc' ? 'desc' : $defaultDirection);

        return ['column' => $col, 'direction' => $dir];
    }
}
