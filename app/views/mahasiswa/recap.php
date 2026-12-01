<?php
// Rekap kehadiran milik praktikan sendiri.
// URL: GET /mahasiswa/recap (RecapController@mine)
$pageTitle = 'Rekap Saya - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course  = $course ?? [];
$records = $records ?? [];
$summary = $summary ?? ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Rekap Kehadiran Saya &mdash; <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?></h3>
            <span class="text-white-50 small">Ringkasan total kehadiran dan rincian setiap pertemuan.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm">&larr; Dashboard</a>
        </td>
    </tr>
</table>

<section id="ringkasan" class="mb-4">
    <div class="card" style="max-width: 460px;">
        <div class="card-header fw-semibold text-white">Ringkasan Kehadiran</div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0 align-middle">
                <tr>
                    <td class="ps-3 text-white-50">Hadir</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-success"><?= (int) ($summary['hadir'] ?? 0) ?></td>
                </tr>
                <tr>
                    <td class="ps-3 text-white-50">Izin</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-info"><?= (int) ($summary['izin'] ?? 0) ?></td>
                </tr>
                <tr>
                    <td class="ps-3 text-white-50">Sakit</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-warning"><?= (int) ($summary['sakit'] ?? 0) ?></td>
                </tr>
                <tr>
                    <td class="ps-3 text-white-50">Alpa</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-danger"><?= (int) ($summary['alpa'] ?? 0) ?></td>
                </tr>
            </table>
        </div>
    </div>
</section>

<section id="detail">
    <div class="card">
        <div class="card-header fw-semibold text-white">Rincian Per Pertemuan</div>
        <div class="card-body p-0">
            <?php if (empty($records)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada pertemuan yang dijadwalkan.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3" style="width: 16%;">Pertemuan</th>
                            <th style="width: 16%;">Tanggal</th>
                            <th>Topik / Catatan</th>
                            <th class="text-center" style="width: 14%;">Status</th>
                            <th class="pe-3" style="width: 22%;">Waktu Tercatat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row): ?>
                            <?php
                            $st = $row['status'] ?? 'belum';
                            $badge = match ($st) {
                                'hadir' => 'bg-success',
                                'izin'  => 'bg-info text-dark',
                                'sakit' => 'bg-warning text-dark',
                                'alpa'  => 'bg-danger',
                                default => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold text-info">Pertemuan <?= (int) $row['session_number'] ?></td>
                                <td class="text-white small font-monospace"><?= e($row['session_date']) ?></td>
                                <td class="text-white-50 small"><?= e($row['note'] ?: '-') ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $badge ?> text-uppercase" style="font-size: 0.7rem;"><?= e($st) ?></span>
                                </td>
                                <td class="pe-3 text-white-50 small font-monospace"><?= e($row['recorded_at'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>