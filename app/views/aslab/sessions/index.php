<?php
// Daftar sesi (pertemuan) pada Praktikum Jarkom aktif.
// URL: GET /aslab/sessions (LabSessionController@index)
$pageTitle = 'Sesi Praktikum - Presensi Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course   = $course ?? ['name' => 'Praktikum Jaringan Komputer'];
$sessions = $sessions ?? [];
$success  = $success ?? null;
$error    = $error ?? null;
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Sesi Praktikum: <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?></h3>
            <span class="text-white-50 small">Kelola jadwal pertemuan, buka/tutup sesi presensi token dinamis, dan pantau kehadiran.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm me-2">&larr; Dashboard</a>
            <a href="/aslab/sessions/form" class="btn btn-primary btn-sm">+ Buat Sesi Baru</a>
        </td>
    </tr>
</table>

<?php if (!empty($success)): ?>
    <div class="alert alert-success small mb-4"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger small mb-4"><?= e($error) ?></div>
<?php endif; ?>

<section id="daftar-sesi">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Daftar Pertemuan</span>
            <span class="text-white-50 small">Total: <?= count($sessions) ?> sesi</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($sessions)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada sesi pertemuan yang dibuat.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3" style="width: 14%;">Pertemuan</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th>Catatan / Materi</th>
                            <th class="text-center" style="width: 13%;">Status</th>
                            <th style="width: 16%;">Dibuka</th>
                            <th style="width: 16%;">Ditutup</th>
                            <th class="pe-3 text-end" style="width: 14%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $row): ?>
                            <?php
                            $st = $row['status'] ?? 'draft';
                            $badge = match ($st) {
                                'open'   => ['bg-success', 'Terbuka'],
                                'closed' => ['bg-secondary', 'Ditutup'],
                                default  => ['bg-warning text-dark', 'Belum Dibuka'],
                            };
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold text-info">Pertemuan <?= (int) $row['session_number'] ?></td>
                                <td class="text-white small font-monospace"><?= e($row['session_date']) ?></td>
                                <td class="text-white-50 small"><?= e($row['note'] ?: '-') ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $badge[0] ?>" style="font-size: 0.72rem;"><?= $badge[1] ?></span>
                                </td>
                                <td class="text-white-50 small font-monospace"><?= e($row['opened_at'] ?? '-') ?></td>
                                <td class="text-white-50 small font-monospace"><?= e($row['closed_at'] ?? '-') ?></td>
                                <td class="pe-3 text-end">
                                    <a href="/aslab/sessions/show?id=<?= (int) $row['id'] ?>" class="btn btn-outline-info btn-sm">
                                        Layar Sesi
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>