<?php
// Aslab mengisi nilai praktikan per komponen.
// URL: GET /grades (GradeController@input), kirim ke POST /grades/input
$pageTitle = 'Penilaian Praktikan - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course     = $course ?? [];
$components = $components ?? [];
$students   = $students ?? [];
$grades     = $grades ?? []; // Format: $grades[student_id][component_id] => score
$success    = $success ?? null;
$error      = $error ?? null;
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Penilaian Praktikan</h3>
            <span class="text-white-50 small">Input nilai skala 0&ndash;100 untuk masing-masing komponen penilaian.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm me-2">&larr; Dashboard</a>
            <a href="/grades/components" class="btn btn-outline-info btn-sm">Atur Komponen &amp; Bobot</a>
        </td>
    </tr>
</table>

<?php if (!empty($success)): ?>
    <div class="alert alert-success small mb-4"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger small mb-4"><?= e($error) ?></div>
<?php endif; ?>

<section id="input-nilai">
    <div class="card">
        <div class="card-header fw-semibold text-white">
            Lembar Penilaian &mdash; <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?>
        </div>
        <div class="card-body p-0">
            <?php if (empty($components)): ?>
                <div class="p-4 text-center">
                    <p class="text-white-50 small mb-3">Belum ada komponen penilaian yang dibuat.</p>
                    <a href="/grades/components" class="btn btn-primary btn-sm">+ Buat Komponen Nilai Pertama</a>
                </div>
            <?php elseif (empty($students)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Belum ada praktikan terdaftar.</p>
            <?php else: ?>
                <form method="post" action="/grades/input" class="m-0 p-0 bg-transparent">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="course_id" value="<?= (int) ($course['id'] ?? 0) ?>">

                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 align-middle">
                            <thead>
                                <tr class="small text-white-50">
                                    <th class="ps-3" style="width: 15%;">NIM</th>
                                    <th style="width: 22%;">Nama Praktikan</th>
                                    <?php foreach ($components as $c): ?>
                                        <th class="text-center">
                                            <?= e($c['name']) ?><br>
                                            <span class="text-info fw-normal">(<?= number_format((float) $c['weight'], 0) ?>%)</span>
                                        </th>
                                    <?php endforeach; ?>
                                    <th class="pe-3 text-end" style="width: 14%;">Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $st): ?>
                                    <?php
                                    $sid = (int) $st['id'];
                                    $weightedTotal = 0.0;
                                    ?>
                                    <tr>
                                        <td class="ps-3 font-monospace text-info fw-semibold"><?= e($st['username']) ?></td>
                                        <td class="text-white"><?= e($st['name']) ?></td>
                                        <?php foreach ($components as $c): ?>
                                            <?php
                                            $cid = (int) $c['id'];
                                            $val = $grades[$sid][$cid] ?? '';
                                            if ($val !== '') {
                                                $weightedTotal += ((float) $val) * ((float) $c['weight'] / 100.0);
                                            }
                                            ?>
                                            <td class="text-center" style="min-width: 110px;">
                                                <input type="number" step="0.01" min="0" max="100"
                                                       name="grade[<?= $sid ?>][<?= $cid ?>]"
                                                       value="<?= $val !== '' ? e((string) $val) : '' ?>"
                                                       class="form-control form-control-sm text-center font-monospace my-0 mx-auto"
                                                       style="max-width: 95px;" placeholder="0">
                                            </td>
                                        <?php endforeach; ?>
                                        <td class="pe-3 text-end font-monospace fw-bold text-white">
                                            <?= number_format($weightedTotal, 2) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 border-top border-secondary text-end">
                        <button type="submit" class="btn btn-primary px-4">Simpan Semua Nilai</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>