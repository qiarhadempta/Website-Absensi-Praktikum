<?php
// Membuat sesi praktikum baru (berstatus draft / belum dibuka).
// URL: GET /aslab/sessions/form, kirim ke POST /aslab/sessions/save (LabSessionController@form)
$pageTitle = 'Buat Sesi - Presensi Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course     = $course ?? [];
$errors     = $errors ?? [];
$old        = $old ?? [];
$nextNumber = $nextNumber ?? 1;

$valNumber = $old['number'] ?? $nextNumber;
$valDate   = $old['date'] ?? date('Y-m-d');
$valNote   = $old['note'] ?? '';
?>

<section id="form-sesi" class="py-2">
    <table class="table table-borderless mx-auto" style="max-width: 580px;">
        <tr>
            <td class="p-0">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white">Buat Sesi Pertemuan Baru</h4>
                        <a href="/aslab/sessions" class="small text-info text-decoration-none">&larr; Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="/aslab/sessions/save" class="m-0 p-0 bg-transparent">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="course_id" value="<?= (int) ($course['id'] ?? 0) ?>">

                            <table class="table table-borderless align-middle mb-0">
                                <tr>
                                    <td class="ps-0" style="width: 34%;">
                                        <label for="number" class="form-label text-white mb-0">Pertemuan Ke-</label>
                                    </td>
                                    <td class="pe-0">
                                        <input type="number" id="number" name="number" class="form-control my-0"
                                               min="1" max="30" value="<?= e((string) $valNumber) ?>" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-0">
                                        <label for="date" class="form-label text-white mb-0">Tanggal</label>
                                    </td>
                                    <td class="pe-0">
                                        <input type="date" id="date" name="date" class="form-control my-0"
                                               value="<?= e($valDate) ?>" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-0 align-top pt-2">
                                        <label for="note" class="form-label text-white mb-0">Topik / Catatan</label>
                                    </td>
                                    <td class="pe-0">
                                        <textarea id="note" name="note" class="form-control my-0" rows="3"
                                                  placeholder="Contoh: Modul 1 - Pengenalan Kabel UTP & Crimping"><?= e($valNote) ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="px-0 pt-3 text-end">
                                        <a href="/aslab/sessions" class="btn btn-outline-light me-2">Batal</a>
                                        <button type="submit" class="btn btn-primary px-4">Simpan Sesi</button>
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