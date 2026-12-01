<?php
// Aslab mencatat poin keaktifan dari sesi tanya jawab / praktik.
// URL: GET /points (PointController@index), kirim ke POST /points
$pageTitle = 'Poin Keaktifan - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course   = $course ?? [];
$students = $students ?? [];
$logs     = $logs ?? [];
$errors   = $errors ?? [];
$success  = $success ?? null;
$old      = $old ?? [];
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Poin Keaktifan Praktikan</h3>
            <span class="text-white-50 small">Catat tambahan poin keaktifan saat sesi diskusi, demo, atau tanya jawab.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm">&larr; Dashboard</a>
        </td>
    </tr>
</table>

<?php if (!empty($success)): ?>
    <div class="alert alert-success small mb-4"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger small mb-4">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- 1. Form Tambah Poin -->
<section id="tambah-poin" class="mb-4">
    <div class="card" style="max-width: 620px;">
        <div class="card-header fw-semibold text-white">Tambah Poin Keaktifan</div>
        <div class="card-body">
            <form method="post" action="/points" class="m-0 p-0 bg-transparent">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="course_id" value="<?= (int) ($course['id'] ?? 0) ?>">

                <table class="table table-borderless align-middle mb-0">
                    <tr>
                        <td class="ps-0" style="width: 30%;">
                            <label for="student_id" class="form-label text-white mb-0">Praktikan</label>
                        </td>
                        <td class="pe-0">
                            <select id="student_id" name="student_id" class="form-select my-0" required>
                                <option value="">-- Pilih Praktikan --</option>
                                <?php foreach ($students as $st): ?>
                                    <?php $selected = ((int) ($old['student_id'] ?? 0) === (int) $st['id']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $st['id'] ?>" <?= $selected ?>>
                                        <?= e($st['username'] . ' - ' . $st['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-0">
                            <label for="points" class="form-label text-white mb-0">Jumlah Poin</label>
                        </td>
                        <td class="pe-0">
                            <input type="number" id="points" name="points" class="form-control my-0"
                                   min="1" max="100" value="<?= e((string) ($old['points'] ?? '5')) ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-0 align-top pt-2">
                            <label for="note" class="form-label text-white mb-0">Keterangan</label>
                        </td>
                        <td class="pe-0">
                            <textarea id="note" name="note" class="form-control my-0" rows="2"
                                      placeholder="Contoh: Berhasil menjawab konfigurasi subnetting di Pertemuan 2" required><?= e($old['note'] ?? '') ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="px-0 pt-3 text-end">
                            <button type="submit" class="btn btn-primary px-4">Simpan Poin</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</section>

<!-- 2. Riwayat Pemberian Poin -->
<section id="riwayat-poin">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Riwayat Poin Keaktifan</span>
            <span class="text-white-50 small">Total catatan: <?= count($logs) ?></span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($logs)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada catatan poin keaktifan.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3" style="width: 18%;">Waktu</th>
                            <th style="width: 24%;">Praktikan</th>
                            <th class="text-center" style="width: 12%;">Poin</th>
                            <th>Keterangan</th>
                            <th class="pe-3" style="width: 18%;">Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $row): ?>
                            <tr>
                                <td class="ps-3 text-white-50 small font-monospace"><?= e($row['created_at']) ?></td>
                                <td class="text-white">
                                    <span class="font-monospace text-info"><?= e($row['username']) ?></span> &mdash; <?= e($row['name']) ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success font-monospace">+<?= (int) $row['points'] ?></span>
                                </td>
                                <td class="text-white-50 small"><?= e($row['note']) ?></td>
                                <td class="pe-3 text-white-50 small"><?= e($row['aslab_name'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>