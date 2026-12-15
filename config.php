<?php
// Konfigurasi Koneksi Database MySQL (dengan fallback JSON lokal agar tetap bisa dijalankan tanpa MySQL aktif)

$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'portal_akademik_umm';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

function getDbConnection(): ?PDO {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    try {
        $pdo = new PDO(
            "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
            $DB_USER,
            $DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        return $pdo;
    } catch (Throwable $e) {
        return null;
    }
}

function getDefaultData(): array {
    $courses = [
        1 => [
            'id' => 1, 'nama_mk' => 'Basis Data', 'dosen' => 'Dr. Andi Pratama',
            'sesi' => [
                ['kelas' => 'A', 'hari' => 'Rabu', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 1 R.201'],
                ['kelas' => 'B', 'hari' => 'Kamis', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 1 R.202'],
                ['kelas' => 'C', 'hari' => 'Jumat', 'mulai' => '13:00', 'selesai' => '14:40', 'ruang' => 'GKB 1 R.203'],
            ],
        ],
        2 => [
            'id' => 2, 'nama_mk' => 'Pemrograman Web', 'dosen' => 'Budi Santoso, M.Kom.',
            'sesi' => [
                ['kelas' => 'A', 'hari' => 'Senin', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 2 R.101'],
                ['kelas' => 'B', 'hari' => 'Selasa', 'mulai' => '10:30', 'selesai' => '12:10', 'ruang' => 'GKB 2 R.102'],
                ['kelas' => 'C', 'hari' => 'Rabu', 'mulai' => '13:00', 'selesai' => '14:40', 'ruang' => 'GKB 2 R.103'],
            ],
        ],
        3 => [
            'id' => 3, 'nama_mk' => 'Rekayasa Perangkat Lunak', 'dosen' => 'Siti Rahma, M.T.',
            'sesi' => [
                ['kelas' => 'A', 'hari' => 'Selasa', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 3 R.301'],
                ['kelas' => 'B', 'hari' => 'Kamis', 'mulai' => '10:30', 'selesai' => '12:10', 'ruang' => 'GKB 3 R.302'],
                ['kelas' => 'C', 'hari' => 'Jumat', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 3 R.303'],
            ],
        ],
        4 => [
            'id' => 4, 'nama_mk' => 'Interaksi Manusia dan Komputer', 'dosen' => 'Dr. Hendra Wijaya',
            'sesi' => [
                ['kelas' => 'A', 'hari' => 'Kamis', 'mulai' => '13:00', 'selesai' => '14:40', 'ruang' => 'GKB 1 R.204'],
                ['kelas' => 'B', 'hari' => 'Senin', 'mulai' => '13:00', 'selesai' => '14:40', 'ruang' => 'GKB 1 R.205'],
                ['kelas' => 'C', 'hari' => 'Rabu', 'mulai' => '10:30', 'selesai' => '12:10', 'ruang' => 'GKB 1 R.206'],
            ],
        ],
        5 => [
            'id' => 5, 'nama_mk' => 'Jaringan Komputer', 'dosen' => 'Rina Kusuma, M.Kom.',
            'sesi' => [
                ['kelas' => 'A', 'hari' => 'Jumat', 'mulai' => '10:30', 'selesai' => '12:10', 'ruang' => 'GKB 2 R.201'],
                ['kelas' => 'B', 'hari' => 'Selasa', 'mulai' => '13:00', 'selesai' => '14:40', 'ruang' => 'GKB 2 R.202'],
                ['kelas' => 'C', 'hari' => 'Senin', 'mulai' => '10:30', 'selesai' => '12:10', 'ruang' => 'GKB 2 R.203'],
            ],
        ],
    ];

    // Kondisi awal langsung mencerminkan jadwal Pemrograman Web yang baru digeser sistem (bentrok dengan Basis Data)
    $selected = [
        1 => $courses[1]['sesi'][0],
        2 => ['kelas' => 'A', 'hari' => 'Rabu', 'mulai' => '08:40', 'selesai' => '10:20', 'ruang' => 'GKB 2 R.101'],
        3 => $courses[3]['sesi'][0],
        4 => $courses[4]['sesi'][0],
        5 => $courses[5]['sesi'][0],
    ];

    $logs = [
        [
            'at' => date('d M Y, H:i'),
            'sys' => true,
            'ack' => false,
            'txt' => 'Jadwal Pemrograman Web dipindahkan oleh sistem dari Senin 08.40–10.20 ke Rabu 08.40–10.20.',
        ],
        [
            'at' => date('d M Y, H:i'),
            'sys' => true,
            'ack' => false,
            'txt' => 'Bentrok terdeteksi: Pemrograman Web dengan Basis Data.',
        ],
    ];

    return [
        'courses' => $courses,
        'selected' => $selected,
        'logs' => $logs,
    ];
}

function loadState(): array {
    $file = __DIR__ . '/data_demo.json';
    if (file_exists($file)) {
        $parsed = json_decode(file_get_contents($file), true);
        if (is_array($parsed) && isset($parsed['selected'], $parsed['logs'])) {
            $def = getDefaultData();
            $parsed['courses'] = $def['courses'];
            return $parsed;
        }
    }
    return getDefaultData();
}

function saveState(array $state): void {
    $file = __DIR__ . '/data_demo.json';
    file_put_contents($file, json_encode([
        'selected' => $state['selected'],
        'logs' => $state['logs'],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
