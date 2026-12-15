<?php
require_once __DIR__ . '/config.php';

$pdo = getDbConnection();
$dbMode = $pdo !== null ? 'MySQL (portal_akademik_umm)' : 'Penyimpanan Lokal (JSON)';
$state = loadState();
$tab = ($_GET['tab'] ?? 'jadwal') === 'riwayat' ? 'riwayat' : 'jadwal';
$flash = $_GET['msg'] ?? '';

function fmtTime(string $t): string {
    return str_replace(':', '.', $t);
}

function fmtSlot(array $s): string {
    return $s['hari'] . ' ' . fmtTime($s['mulai']) . '–' . fmtTime($s['selesai']);
}

function isOverlap(array $a, array $b): bool {
    return $a['hari'] === $b['hari'] && $a['mulai'] < $b['selesai'] && $b['mulai'] < $a['selesai'];
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    $msg = '';

    if ($action === 'pindah') {
        $courseId = (int)($_POST['course_id'] ?? 0);
        $sessionIdx = (int)($_POST['session_idx'] ?? -1);
        if (isset($state['courses'][$courseId]['sesi'][$sessionIdx])) {
            $old = $state['selected'][$courseId];
            $new = $state['courses'][$courseId]['sesi'][$sessionIdx];
            $state['selected'][$courseId] = $new;
            $state['logs'][] = [
                'at' => date('d M Y, H:i'),
                'sys' => false,
                'ack' => true,
                'txt' => 'Kamu pindah kelas ' . $state['courses'][$courseId]['nama_mk'] . ' dari Kelas ' . $old['kelas'] . ' (' . fmtSlot($old) . ') ke Kelas ' . $new['kelas'] . ' (' . fmtSlot($new) . '). Presensi dicatat pada sesi baru.',
            ];
            saveState($state);
            $msg = 'Sesi berhasil dipindahkan.';
        }
    } elseif ($action === 'ack') {
        foreach ($state['logs'] as &$l) {
            $l['ack'] = true;
        }
        unset($l);
        saveState($state);
    } elseif ($action === 'reset') {
        $state = getDefaultData();
        saveState($state);
        $msg = 'Skenario diulang ke kondisi awal.';
    }

    header('Location: index.php?tab=' . urlencode($tab) . ($msg !== '' ? '&msg=' . urlencode($msg) : ''));
    exit;
}

$daysOrder = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5];
$courseIds = array_keys($state['selected']);
usort($courseIds, function ($a, $b) use ($state, $daysOrder) {
    $sa = $state['selected'][$a];
    $sb = $state['selected'][$b];
    $d = ($daysOrder[$sa['hari']] ?? 99) <=> ($daysOrder[$sb['hari']] ?? 99);
    return $d !== 0 ? $d : strcmp($sa['mulai'], $sb['mulai']);
});

$conflicts = [];
foreach ($courseIds as $i) {
    foreach ($courseIds as $j) {
        if ($i !== $j && isOverlap($state['selected'][$i], $state['selected'][$j])) {
            $conflicts[$i][] = $j;
        }
    }
}

$pending = array_values(array_filter($state['logs'], fn($l) => !empty($l['sys']) && empty($l['ack'])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portal Akademik UMM — Jadwal Kuliah (PRD Only)</title>
<style>
  /* Tampilan dasar utilitarian (hasil baseline PRD Only tanpa Design System) */
  body{margin:16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;background:#ffffff;color:#222222}
  .container{max-width:960px;margin:0 auto}
  .header-bar{border-bottom:2px solid #333;padding-bottom:8px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px}
  h1{margin:0;font-size:18px}
  .sub{color:#555;font-size:12px}
  .notice{background:#ffffcc;border:1px solid #cc9900;padding:10px;margin-bottom:12px}
  .msg{background:#e6f2ff;border:1px solid #3366cc;padding:8px;margin-bottom:12px}
  .nav{margin-bottom:10px}
  .nav a{display:inline-block;padding:6px 12px;border:1px solid #999;background:#eee;color:#000;text-decoration:none;margin-right:4px}
  .nav a.active{background:#333;color:#fff;font-weight:bold}
  table{width:100%;border-collapse:collapse;margin-bottom:16px}
  th,td{border:1px solid #999;padding:8px;text-align:left;vertical-align:top}
  th{background:#e5e5e5}
  tr.conflict{background:#ffdddd}
  .badge-err{color:#b00000;font-weight:bold}
  .badge-ok{color:#006600;font-weight:bold}
  .alt-box{margin-top:6px;padding:6px;background:#fff5f5;border:1px dashed #b00000;font-size:12px}
  .alt-row{margin-top:4px;padding-top:4px;border-top:1px solid #ddd;display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}
  button{padding:4px 10px;cursor:pointer;font-size:12px}
  button:disabled{cursor:not-allowed;opacity:0.5}
  footer{margin-top:20px;padding-top:8px;border-top:1px solid #ccc;font-size:11px;color:#666;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px}
</style>
</head>
<body>
<div class="container">
  <div class="header-bar">
    <div>
      <h1>Portal Akademik UMM - Jadwal Kuliah</h1>
      <div class="sub">Mahasiswa: Suryo Wisodono Prayogo (Informatika Smt 7) | DB: <?= htmlspecialchars($dbMode) ?></div>
    </div>
    <div>
      <a href="?tab=riwayat">Notifikasi<?= count($pending) ? ' (' . count($pending) . ' baru)' : '' ?></a>
    </div>
  </div>

  <?php if ($flash !== ''): ?>
    <div class="msg"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <?php if (!empty($pending) || !empty($conflicts)): ?>
    <div class="notice">
      <strong>Peringatan Perubahan Jadwal:</strong>
      <?php if (!empty($pending)): ?>
        <ul style="margin:6px 0;padding-left:18px">
          <?php foreach ($pending as $p): ?>
            <li><?= htmlspecialchars($p['txt']) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($conflicts)): ?>
        <p style="margin:6px 0">
          Mata kuliah bentrok: <b><?= htmlspecialchars(implode(', ', array_map(fn($id) => $state['courses'][$id]['nama_mk'], array_keys($conflicts)))) ?></b>.
          Silakan pilih kelas pengganti pada kolom Status/Sesi Pengganti. Presensi dicatat pada sesi yang dipilih (asumsi, konfirmasi BAA).
        </p>
      <?php endif; ?>
      <?php if (!empty($pending)): ?>
        <form method="post" style="margin-top:6px">
          <input type="hidden" name="action" value="ack">
          <button type="submit">Saya sudah membaca</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="nav">
    <a class="<?= $tab === 'jadwal' ? 'active' : '' ?>" href="?tab=jadwal">Jadwal Kuliah</a>
    <a class="<?= $tab === 'riwayat' ? 'active' : '' ?>" href="?tab=riwayat">Riwayat Perubahan</a>
  </div>

  <?php if ($tab === 'riwayat'): ?>
    <table>
      <thead>
        <tr><th style="width:160px">Waktu</th><th>Keterangan Perubahan</th><th style="width:90px">Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($state['logs'])): ?>
          <tr><td colspan="3" style="text-align:center;color:#666">Belum ada perubahan jadwal.</td></tr>
        <?php else: ?>
          <?php foreach (array_reverse($state['logs']) as $l): ?>
            <tr>
              <td><?= htmlspecialchars($l['at']) ?></td>
              <td><?= htmlspecialchars($l['txt']) ?></td>
              <td><?= (!empty($l['sys']) && empty($l['ack'])) ? '<span class="badge-err">BARU</span>' : 'Dibaca' ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Hari</th>
          <th>Waktu</th>
          <th>Mata Kuliah</th>
          <th>Ruang</th>
          <th>Status &amp; Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courseIds as $id):
          $s = $state['selected'][$id];
          $c = $state['courses'][$id];
          $cf = $conflicts[$id] ?? [];
        ?>
          <tr class="<?= !empty($cf) ? 'conflict' : '' ?>">
            <td><?= htmlspecialchars($s['hari']) ?></td>
            <td><?= fmtTime($s['mulai']) ?>–<?= fmtTime($s['selesai']) ?></td>
            <td>
              <b><?= htmlspecialchars($c['nama_mk']) ?></b><br>
              <span class="sub"><?= htmlspecialchars($c['dosen']) ?> (Kelas <?= htmlspecialchars($s['kelas']) ?>)</span>
            </td>
            <td><?= htmlspecialchars($s['ruang']) ?></td>
            <td>
              <?php if (!empty($cf)): ?>
                <span class="badge-err">BENTROK</span> dengan <?= htmlspecialchars(implode(', ', array_map(fn($pid) => $state['courses'][$pid]['nama_mk'], $cf))) ?>
                <div class="alt-box">
                  <b>Pilih Sesi Pengganti:</b>
                  <?php foreach ($c['sesi'] as $idx => $alt):
                    if ($alt['kelas'] === $s['kelas']) continue;
                    $altCf = [];
                    foreach ($courseIds as $otherId) {
                        if ($otherId !== $id && isOverlap($alt, $state['selected'][$otherId])) {
                            $altCf[] = $state['courses'][$otherId]['nama_mk'];
                        }
                    }
                  ?>
                    <div class="alt-row">
                      <span>
                        Kelas <?= htmlspecialchars($alt['kelas']) ?> (<?= htmlspecialchars(fmtSlot($alt)) ?>, <?= htmlspecialchars($alt['ruang']) ?>)
                        <?= !empty($altCf) ? '<br><span class="badge-err">Bentrok dengan ' . htmlspecialchars(implode(', ', $altCf)) . '</span>' : '' ?>
                      </span>
                      <form method="post" style="margin:0">
                        <input type="hidden" name="action" value="pindah">
                        <input type="hidden" name="course_id" value="<?= (int)$id ?>">
                        <input type="hidden" name="session_idx" value="<?= (int)$idx ?>">
                        <button type="submit" <?= !empty($altCf) ? 'disabled' : '' ?>>Pindah</button>
                      </form>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <span class="badge-ok">Aman</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <footer>
    <span>Data contoh/simulasi (bukan data resmi SIAKAD UMM).</span>
    <form method="post" style="margin:0">
      <input type="hidden" name="action" value="reset">
      <button type="submit" style="font-size:11px">Ulangi skenario awal</button>
    </form>
  </footer>
</div>
</body>
</html>
