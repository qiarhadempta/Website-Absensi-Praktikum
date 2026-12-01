<?php
// Rekap presensi dan nilai satu praktikum aktif (Admin & Aslab).
// URL: GET /recap (RecapController@course), unduh CSV: GET /recap/export
$pageTitle = 'Rekapitulasi - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course   = $course ?? [];
$sessions = $sessions ?? [];
$rows     = $rows ?? [];
?>

<style>
@media print {
    header, nav, .no-print, footer { display: none !important; }
    body, .card { background: #fff !important; color: #000 !important; border: 1px solid #ccc !important; }
    table, th, td { color: #000 !important; border-color: #999 !important; }
}
</style>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Rekapitulasi: <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?></h3>
            <span class="text-white-50 small">
                Periode <?= e($course['term'] ?? '-') ?> &bull; Matriks kehadiran per pertemuan, poin keaktifan, dan nilai akhir.
            </span>
        </td>
        <td class="p-0 text-end no-print">
            <a href="/dashboard" class="btn btn-outline-light btn-sm me-2">&larr; Dashboard</a>
            <button type="button" onclick="window.print()" class="btn btn-outline-info btn-sm me-2">Cetak / PDF</button>
            <a href="/recap/export" class="btn btn-primary btn-sm">Unduh CSV (Excel)</a>
        </td>
    </tr>
</table>

<section id="rekap">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Tabel Rekap Praktikan (<?= count($rows) ?> mahasiswa)</span>
            <span class="text-white-50 small">H = Hadir, I = Izin, S = Sakit, A = Alpa</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($rows)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada data praktikan terdaftar.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead>
                            <tr class="small text-white-50">
                                <th class="ps-3" style="width: 13%;">NIM</th>
                                <th style="width: 20%;">Nama Praktikan</th>
                                <?php foreach ($sessions as $s): ?>
                                    <th class="text-center">P<?= (int) $s['session_number'] ?></th>
                                <?php endforeach; ?>
                                <th class="text-center text-success">H</th>
                                <th class="text-center text-info">I</th>
                                <th class="text-center text-warning">S</th>
                                <th class="text-center text-danger">A</th>
                                <th class="text-center">Poin</th>
                                <th class="pe-3 text-end">Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td class="ps-3 font-monospace text-info fw-semibold"><?= e($row['username']) ?></td>
                                    <td class="text-white"><?= e($row['name']) ?></td>
                                    <?php foreach ($sessions as $s): ?>
                                        <?php
                                        $sid = (int) $s['id'];
                                        $st  = $row['per_session'][$sid] ?? '-';
                                        $codeMap = [
                                            'hadir' => '<span class="badge bg-success">H</span>',
                                            'izin'  => '<span class="badge bg-info text-dark">I</span>',
                                            'sakit' => '<span class="badge bg-warning text-dark">S</span>',
                                            'alpa'  => '<span class="badge bg-danger">A</span>',
                                        ];
                                        ?>
                                        <td class="text-center"><?= $codeMap[$st] ?? '<span class="text-white-50">-</span>' ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-center font-monospace text-white"><?= (int) $row['hadir'] ?></td>
                                    <td class="text-center font-monospace text-white"><?= (int) $row['izin'] ?></td>
                                    <td class="text-center font-monospace text-white"><?= (int) $row['sakit'] ?></td>
                                    <td class="text-center font-monospace text-white"><?= (int) $row['alpa'] ?></td>
                                    <td class="text-center font-monospace text-info fw-semibold"><?= (int) $row['total_points'] ?></td>
                                    <td class="pe-3 text-end font-monospace fw-bold text-white">
                                        <?= number_format((float) $row['final_grade'], 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>