<?php
// Layar aslab: kode presensi dinamis, tombol buka/tutup sesi, dan daftar kehadiran.
// URL: GET /aslab/sessions/show?id= (LabSessionController@show)
$pageTitle = 'Layar Sesi - Presensi Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course      = $course ?? [];
$session     = $session ?? [];
$attendances = $attendances ?? [];
$success     = $success ?? null;
$error       = $error ?? null;

$sessionId = (int) ($session['id'] ?? 0);
$status    = $session['status'] ?? 'draft';
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">
                Pertemuan <?= (int) ($session['session_number'] ?? 0) ?> &mdash; <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?>
            </h3>
            <span class="text-white-50 small">
                Tanggal: <?= e($session['session_date'] ?? '-') ?>
                <?php if (!empty($session['note'])): ?>
                    &bull; Topik: <?= e($session['note']) ?>
                <?php endif; ?>
            </span>
        </td>
        <td class="p-0 text-end">
            <a href="/aslab/sessions" class="btn btn-outline-light btn-sm">&larr; Daftar Sesi</a>
        </td>
    </tr>
</table>

<?php if (!empty($success)): ?>
    <div class="alert alert-success small mb-4"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger small mb-4"><?= e($error) ?></div>
<?php endif; ?>

<!-- 1. Panel Kontrol Sesi & Layar Kode Token Dinamis -->
<section id="kode" class="mb-4">
    <div class="card text-center">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Token Presensi Dinamis</span>
            <?php if ($status === 'open'): ?>
                <span class="badge bg-success">SESI TERBUKA</span>
            <?php elseif ($status === 'closed'): ?>
                <span class="badge bg-secondary">SESI DITUTUP</span>
            <?php else: ?>
                <span class="badge bg-warning text-dark">BELUM DIBUKA</span>
            <?php endif; ?>
        </div>
        <div class="card-body py-4">
            <?php if ($status === 'open'): ?>
                <p class="text-white-50 small mb-2">
                    Tampilkan kode ini kepada praktikan. Kode diperbarui otomatis setiap 15 detik.
                </p>
                <div id="session-code"
                     data-session-id="<?= e((string) $sessionId) ?>"
                     class="font-monospace fw-bold text-info my-3"
                     style="font-size: 4rem; letter-spacing: 0.45rem;">
                    <?= e($initialToken ?? '------') ?>
                </div>
                <div id="token-countdown" class="text-white-50 small mb-4">
                    Memperbarui token otomatis...
                </div>

                <form method="post" action="/aslab/sessions/close" class="d-inline m-0 p-0 bg-transparent"
                      onsubmit="return confirm('Tutup sesi presensi ini? Praktikan tidak lagi dapat mengirim token setelah sesi ditutup.');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $sessionId ?>">
                    <button type="submit" class="btn btn-danger px-4">Tutup Sesi Presensi</button>
                </form>

            <?php elseif ($status === 'draft'): ?>
                <p class="text-white-50 small mb-3">
                    Sesi ini belum dibuka. Klik tombol di bawah untuk mulai menampilkan token presensi bagi praktikan.
                </p>
                <form method="post" action="/aslab/sessions/open" class="d-inline m-0 p-0 bg-transparent">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $sessionId ?>">
                    <button type="submit" class="btn btn-primary px-4">Buka Sesi Presensi</button>
                </form>

            <?php else: ?>
                <p class="text-white-50 small mb-2">
                    Sesi presensi telah ditutup pada <span class="font-monospace text-white"><?= e($session['closed_at'] ?? '-') ?></span>.
                </p>
                <p class="text-white-50 small mb-0">
                    Gunakan tombol <strong>Koreksi Presensi Manual</strong> di bawah jika ada praktikan yang izin, sakit, atau presensi susulan.
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 2. Daftar Kehadiran Praktikan -->
<section id="kehadiran">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Daftar Kehadiran (<?= count($attendances) ?> tercatat)</span>
            <a href="/aslab/attendance/manual?session_id=<?= $sessionId ?>" class="btn btn-outline-info btn-sm">
                + Koreksi / Input Manual
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($attendances)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada praktikan yang tercatat hadir pada sesi ini.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3" style="width: 16%;">NIM</th>
                            <th>Nama Praktikan</th>
                            <th class="text-center" style="width: 12%;">Status</th>
                            <th style="width: 18%;">Waktu Tercatat</th>
                            <th style="width: 12%;">Sumber</th>
                            <th class="pe-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendances as $row): ?>
                            <?php
                            $attStatus = $row['status'] ?? 'hadir';
                            $stBadge = match ($attStatus) {
                                'hadir' => 'bg-success',
                                'izin'  => 'bg-info text-dark',
                                'sakit' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                            ?>
                            <tr>
                                <td class="ps-3 font-monospace text-info fw-semibold"><?= e($row['username']) ?></td>
                                <td class="text-white"><?= e($row['name']) ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $stBadge ?> text-uppercase" style="font-size: 0.7rem;"><?= e($attStatus) ?></span>
                                </td>
                                <td class="text-white-50 small font-monospace"><?= e($row['recorded_at'] ?? '-') ?></td>
                                <td class="text-white-50 small text-uppercase"><?= e($row['source'] ?? 'token') ?></td>
                                <td class="pe-3 text-white-50 small"><?= e($row['reason'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>