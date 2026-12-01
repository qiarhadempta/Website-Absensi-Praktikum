<?php
// Praktikan memasukkan kode presensi dan melihat riwayat presensinya.
// URL: GET /mahasiswa/attendance, kirim ke POST /mahasiswa/attendance (AttendanceController@submit)
$pageTitle = 'Presensi - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$openSessions = $openSessions ?? [];
$history      = $history ?? [];
$error        = $error ?? null;
$success      = $success ?? null;
$old          = $old ?? [];
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Presensi Praktikum</h3>
            <span class="text-white-50 small">Masukkan kode token dinamis yang ditampilkan Aslab saat sesi dibuka.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm">&larr; Dashboard</a>
        </td>
    </tr>
</table>

<?php if (!empty($success)): ?>
    <div class="alert alert-success small mb-4"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger small mb-4"><?= e($error) ?></div>
<?php endif; ?>

<!-- 1. Form Input Token Presensi -->
<section id="input-kode" class="mb-4">
    <div class="card">
        <div class="card-header fw-semibold text-white">
            Input Kode Token Presensi
        </div>
        <div class="card-body">
            <?php if (empty($openSessions)): ?>
                <p class="text-white-50 small mb-0">
                    Saat ini belum ada sesi presensi yang dibuka oleh Asisten Laboratorium.
                </p>
            <?php else: ?>
                <form method="post" action="/mahasiswa/attendance" class="m-0 p-0 bg-transparent">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <table class="table table-borderless align-middle mb-0">
                        <tr>
                            <td class="ps-0" style="width: 24%;">
                                <label for="session_id" class="form-label text-white mb-0">Sesi Pertemuan</label>
                            </td>
                            <td class="pe-0">
                                <select id="session_id" name="session_id" class="form-select my-0" required>
                                    <?php foreach ($openSessions as $sess): ?>
                                        <?php $selected = ((int) ($old['session_id'] ?? 0) === (int) $sess['id']) ? 'selected' : ''; ?>
                                        <option value="<?= (int) $sess['id'] ?>" <?= $selected ?>>
                                            Pertemuan <?= (int) $sess['session_number'] ?> (<?= e($sess['session_date']) ?>)<?= !empty($sess['note']) ? ' - ' . e($sess['note']) : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-0">
                                <label for="code" class="form-label text-white mb-0">Kode Token (6 Karakter)</label>
                            </td>
                            <td class="pe-0">
                                <input type="text" id="code" name="code" class="form-control font-monospace text-uppercase my-0"
                                       maxlength="6" autocomplete="off" placeholder="Contoh: A7K9P2"
                                       value="<?= e($old['code'] ?? '') ?>" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="px-0 pt-3 text-end">
                                <button type="submit" class="btn btn-primary px-4">Kirim Presensi</button>
                            </td>
                        </tr>
                    </table>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 2. Riwayat Presensi Praktikan -->
<section id="riwayat">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Riwayat Presensi Saya</span>
            <span class="text-white-50 small">Total: <?= count($history) ?> pertemuan</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($history)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada riwayat presensi.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3" style="width: 15%;">Pertemuan</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th>Topik / Catatan</th>
                            <th class="text-center" style="width: 13%;">Status</th>
                            <th class="pe-3" style="width: 22%;">Waktu Tercatat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $row): ?>
                            <?php
                            $st = $row['status'] ?? 'alpa';
                            $badge = match ($st) {
                                'hadir' => 'bg-success',
                                'izin'  => 'bg-info text-dark',
                                'sakit' => 'bg-warning text-dark',
                                default => 'bg-danger',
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