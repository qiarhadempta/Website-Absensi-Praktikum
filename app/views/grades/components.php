<?php
// Atur komponen nilai dan bobot pada Praktikum Jarkom aktif.
// URL: GET /grades/components (GradeController@components), kirim ke POST /grades/components
$pageTitle = 'Komponen Nilai - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course     = $course ?? [];
$components = $components ?? [];
$errors     = $errors ?? [];
$success    = $success ?? null;
$old        = $old ?? [];

$totalWeight = 0.0;
foreach ($components as $c) {
    $totalWeight += (float) $c['weight'];
}
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Komponen &amp; Bobot Penilaian</h3>
            <span class="text-white-50 small">Atur komponen penilaian untuk <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?> (total bobot ideal 100%).</span>
        </td>
        <td class="p-0 text-end">
            <a href="/grades" class="btn btn-outline-light btn-sm">&larr; Kembali ke Input Nilai</a>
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

<section id="komponen" class="mb-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-white">Daftar Komponen Nilai</span>
            <span class="badge <?= abs($totalWeight - 100.0) < 0.01 ? 'bg-success' : 'bg-warning text-dark' ?>">
                Total Bobot: <?= number_format($totalWeight, 2) ?>%
            </span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($components)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada komponen nilai. Tambahkan melalui formulir di bawah.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3">Nama Komponen</th>
                            <th class="text-center" style="width: 18%;">Bobot (%)</th>
                            <th class="pe-3 text-end" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($components as $row): ?>
                            <tr>
                                <td class="ps-3 fw-semibold text-white"><?= e($row['name']) ?></td>
                                <td class="text-center font-monospace text-info"><?= number_format((float) $row['weight'], 2) ?>%</td>
                                <td class="pe-3 text-end">
                                    <form method="post" action="/grades/components/delete" class="d-inline m-0 p-0 bg-transparent"
                                          onsubmit="return confirm('Hapus komponen ini? Seluruh nilai pada komponen ini juga akan terhapus.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="tambah-komponen">
    <div class="card" style="max-width: 560px;">
        <div class="card-header fw-semibold text-white">Tambah Komponen Baru</div>
        <div class="card-body">
            <form method="post" action="/grades/components" class="m-0 p-0 bg-transparent">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="course_id" value="<?= (int) ($course['id'] ?? 0) ?>">

                <table class="table table-borderless align-middle mb-0">
                    <tr>
                        <td class="ps-0" style="width: 34%;">
                            <label for="name" class="form-label text-white mb-0">Nama Komponen</label>
                        </td>
                        <td class="pe-0">
                            <input type="text" id="name" name="name" class="form-control my-0"
                                   placeholder="Contoh: Laporan Praktikum"
                                   value="<?= e($old['name'] ?? '') ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-0">
                            <label for="weight" class="form-label text-white mb-0">Bobot (%)</label>
                        </td>
                        <td class="pe-0">
                            <input type="number" id="weight" name="weight" class="form-control my-0"
                                   step="0.01" min="1" max="100" placeholder="Contoh: 50"
                                   value="<?= e($old['weight'] ?? '') ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="px-0 pt-3 text-end">
                            <button type="submit" class="btn btn-primary px-4">Simpan Komponen</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>