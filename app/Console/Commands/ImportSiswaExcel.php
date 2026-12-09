<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use ZipArchive;

class ImportSiswaExcel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siswa:import
        {file : Path ke file Excel (.xlsx) absen siswa SMKN 1 Bantul}
        {--jurusan= : Filter kode jurusan tertentu (mis. RPL, TKJ, DKV). Kosongkan untuk semua jurusan}
        {--reset-unactivated : Set status=inactive untuk akun siswa yang masih menggunakan password default}
        {--dry-run : Hanya tampilkan ringkasan tanpa menulis ke database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Impor akun siswa SMKN 1 Bantul dari file Excel (.xlsx) dalam status nonaktif (menunggu aktivasi admin)';

    public function handle(): int
    {
        $filePath = (string) $this->argument('file');

        if (! is_file($filePath)) {
            $this->error("File tidak ditemukan: {$filePath}");

            return self::FAILURE;
        }

        $jurusanFilter = strtoupper(trim((string) ($this->option('jurusan') ?? '')));
        $records = $this->parseWorkbook($filePath, $jurusanFilter);

        if ($records === null) {
            $this->error('Gagal membaca struktur file Excel (.xlsx). Pastikan file valid.');

            return self::FAILURE;
        }

        if (count($records) === 0) {
            $this->warn('Tidak ada data siswa yang cocok dengan filter.');

            return self::SUCCESS;
        }

        $this->info('Ditemukan '.count($records).' data siswa'.($jurusanFilter !== '' ? " (Jurusan: {$jurusanFilter})" : ' (Semua Jurusan)').'.');

        if ($this->option('dry-run')) {
            $summary = collect($records)->groupBy('kelas')->map->count();
            foreach ($summary as $kelas => $count) {
                $this->line("  - {$kelas}: {$count} siswa");
            }

            return self::SUCCESS;
        }

        $defaultPassword = config('auth.seed.siswa_password');
        if (! is_string($defaultPassword) || $defaultPassword === '') {
            $this->error('SEED_SISWA_PASSWORD belum dikonfigurasi di .env. Konfigurasikan terlebih dahulu sebelum impor.');

            return self::FAILURE;
        }

        $defaultPasswordHash = Hash::make($defaultPassword);
        $resetUnactivated = (bool) $this->option('reset-unactivated');

        $created = 0;
        $updated = 0;

        foreach ($records as $item) {
            $nis = $item['nisn'];
            $name = $item['name'];
            $kelas = $item['kelas'];
            $jurusan = User::extractJurusanFromKelas($kelas) ?? ($jurusanFilter !== '' ? $jurusanFilter : 'RPL');
            $defaultUsername = Str::slug($name) ?: 'siswa-'.$nis;

            $existing = User::withTrashed()->where('nisn', $nis)->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }

                $updates = [
                    'name' => $name,
                    'kelas' => $kelas,
                    'jurusan' => $jurusan,
                    'role' => 'siswa',
                    'username' => $existing->username ?: $this->uniqueUsername($defaultUsername),
                ];

                // Bersihkan placeholder email lama *@siswa.rpl.sch.id agar akun tetap kosongan
                if ($existing->email && str_ends_with(mb_strtolower($existing->email), '@siswa.rpl.sch.id')) {
                    $updates['email'] = null;
                }

                if ($resetUnactivated && $existing->must_change_password) {
                    $updates['status'] = 'inactive';
                }

                $existing->update($updates);
                if (($updates['status'] ?? null) === 'inactive') {
                    $existing->terminateActiveSessions();
                }

                $updated++;
            } else {
                User::create([
                    'name' => $name,
                    'nisn' => $nis,
                    'kelas' => $kelas,
                    'jurusan' => $jurusan,
                    'username' => $this->uniqueUsername($defaultUsername),
                    'email' => null,
                    'password' => $defaultPasswordHash,
                    'must_change_password' => true,
                    'role' => 'siswa',
                    'status' => 'inactive',
                    'email_verified_at' => null,
                ]);

                $created++;
            }
        }

        $this->info("Impor selesai: {$created} akun baru dibuat (status nonaktif), {$updated} akun diperbarui.");

        return self::SUCCESS;
    }

    /**
     * Parse workbook .xlsx menjadi list data siswa.
     *
     * @return list<array{nisn: string, name: string, kelas: string}>|null
     */
    protected function parseWorkbook(string $path, string $jurusanFilter): ?array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return null;
        }

        try {
            $wbXml = $zip->getFromName('xl/workbook.xml');
            $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

            if (! $wbXml || ! $relsXml) {
                return null;
            }

            $wb = simplexml_load_string($wbXml);
            $rels = simplexml_load_string($relsXml);
            if (! $wb || ! $rels) {
                return null;
            }

            $relMap = [];
            foreach ($rels->Relationship as $rel) {
                $relMap[(string) $rel['Id']] = (string) $rel['Target'];
            }

            $sharedStrings = [];
            $ssXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXml) {
                $ss = simplexml_load_string($ssXml);
                if ($ss) {
                    foreach ($ss->si as $si) {
                        $text = '';
                        if (isset($si->t)) {
                            $text = (string) $si->t;
                        } else {
                            foreach ($si->r as $r) {
                                $text .= (string) $r->t;
                            }
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }

            $records = [];
            $seenNis = [];

            foreach ($wb->sheets->sheet as $sheet) {
                $attrs = $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $rid = (string) ($attrs['id'] ?? '');
                if ($rid === '' || ! isset($relMap[$rid])) {
                    continue;
                }

                $target = 'xl/'.ltrim($relMap[$rid], '/');
                $sheetXml = $zip->getFromName($target);
                if (! $sheetXml) {
                    continue;
                }

                $xml = simplexml_load_string($sheetXml);
                if (! $xml || ! isset($xml->sheetData->row)) {
                    continue;
                }

                $currentKelas = null;

                foreach ($xml->sheetData->row as $row) {
                    $vals = [];
                    foreach ($row->c as $c) {
                        $col = preg_replace('/[0-9]+/', '', (string) $c['r']);
                        $t = (string) $c['t'];
                        $v = isset($c->v) ? (string) $c->v : '';

                        if ($t === 's' && isset($sharedStrings[(int) $v])) {
                            $v = $sharedStrings[(int) $v];
                        } elseif ($t === 'inlineStr' && isset($c->is->t)) {
                            $v = (string) $c->is->t;
                        }

                        $vals[$col] = trim($v);
                    }

                    $colA = $vals['A'] ?? '';
                    if (preg_match('/^KELAS\s*:\s*(.+)$/i', $colA, $match)) {
                        $currentKelas = preg_replace('/\s+/', ' ', trim($match[1]));

                        continue;
                    }

                    if (! $currentKelas || ! ctype_digit($colA)) {
                        continue;
                    }

                    if ($jurusanFilter !== '' && ! preg_match('/\b'.preg_quote($jurusanFilter, '/').'\b/i', $currentKelas)) {
                        continue;
                    }

                    $nis = preg_replace('/\D+/', '', (string) ($vals['B'] ?? ''));
                    $rawName = (string) ($vals['C'] ?? '');

                    if ($nis === '' || trim($rawName) === '' || isset($seenNis[$nis])) {
                        continue;
                    }

                    $seenNis[$nis] = true;
                    $records[] = [
                        'nisn' => $nis,
                        'name' => self::normalizeStudentName($rawName),
                        'kelas' => $currentKelas,
                    ];
                }
            }

            return $records;
        } finally {
            $zip->close();
        }
    }

    /**
     * Rapikan nama siswa dari lembar absen: hapus tanda '*' penanda, normalisasi apostrof,
     * dan ubah dari HURUF KAPITAL ke Title Case rapi.
     */
    public static function normalizeStudentName(string $raw): string
    {
        $clean = str_replace('`', "'", $raw);
        $clean = preg_replace('/\s*\*+\s*$/', '', $clean);
        $clean = preg_replace('/\s+/', ' ', trim($clean));

        $lower = mb_strtolower($clean, 'UTF-8');

        return (string) preg_replace_callback(
            '/(^|[\s\-])(\'?)(\p{L})/u',
            fn (array $m): string => $m[1].$m[2].mb_strtoupper($m[3], 'UTF-8'),
            $lower
        );
    }

    protected function uniqueUsername(string $base): string
    {
        $username = $base;
        $counter = 1;

        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = $base.'-'.$counter++;
        }

        return $username;
    }
}
