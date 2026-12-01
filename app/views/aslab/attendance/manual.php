<?php
// Aslab mencatat atau mengoreksi presensi secara manual. Alasan wajib, dicatat di audit log.
// URL: GET /aslab/attendance/manual?session_id=, kirim ke POST /aslab/attendance/manual (AttendanceController@manual)
$pageTitle = 'Koreksi Presensi - Presensi Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$session  = $session ?? [];
$students = $students ?? [];
$errors   = $errors ?? [];
$old      = $old ?? [];

$sessionId = (int) ($session['id'] ?? 0);
?>

<section id="form-manual" class="py-2">
    <table class="table table-borderless mx-auto" style="max-width: 600px;">
        <tr>
            <td class="p-0">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white">Koreksi Presensi Manual</h4>
                        <a href="/aslab/sessions/show?id=<?= $sessionId ?>" class="small text-info text-decoration-none">&larr; Kembali ke Sesi</a>
                    </div>
                    <div class="card-body">
                        <p class="text-white-50 small mb-3">
                            Pertemuan <?= (int) ($session['session_number'] ?? 0) ?> (<?= e($session['session_date'] ?? '-') ?>).
                            Setiap perubahan manual wajib disertai alasan yang jelas.
                        </p>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="/aslab/attendance/manual" class="m-0 p-0 bg-transparent">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="session_id" value="<?= $sessionId ?>">

                            <table class="table table-borderless align-middle mb-0">
                                <tr>
                                    <td class="ps-0" style="width: 32%;">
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
                                        <label for="status" class="form-label text-white mb-0">Status Kehadiran</label>
                                    </td>
                                    <td class="pe-0">
                                        <?php $valStatus = $old['status'] ?? 'hadir'; ?>
                                        <select id="status" name="status" class="form-select my-0" required>
                                            <option value="hadir" <?= $valStatus === 'hadir' ? 'selected' : '' ?>>Hadir (Susulan)</option>
                                            <option value="izin" <?= $valStatus === 'izin' ? 'selected' : '' ?>>Izin</option>
                                            <option value="sakit" <?= $valStatus === 'sakit' ? 'selected' : '' ?>>Sakit</option>
                                            <option value="alpa" <?= $valStatus === 'alpa' ? 'selected' : '' ?>>Alpa</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-0 align-top pt-2">
                                        <label for="reason" class="form-label text-white mb-0">Alasan (Wajib)</label>
                                    </td>
                                    <td class="pe-0">
                                        <textarea id="reason" name="reason" class="form-control my-0" rows="3"
                                                  placeholder="Contoh: Surat sakit terlampir / kendala koneksi saat sesi dibuka" required><?= e($old['reason'] ?? '') ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="px-0 pt-3 text-end">
                                        <a href="/aslab/sessions/show?id=<?= $sessionId ?>" class="btn btn-outline-light me-2">Batal</a>
                                        <button type="submit" class="btn btn-primary px-4">Simpan Koreksi</button>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>