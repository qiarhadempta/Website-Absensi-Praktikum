<?php
// Praktikan melihat poin dan nilai miliknya sendiri.
// URL: GET /mahasiswa/grades (GradeController@mine)
$pageTitle = 'Nilai Saya - Praktikum Jarkom';
require BASE_PATH . '/app/views/layout/header.php';

$course      = $course ?? [];
$grades      = $grades ?? [];
$totalPoints = (int) ($totalPoints ?? 0);
$finalGrade  = $finalGrade ?? null;
?>

<table class="table table-borderless align-middle mb-4">
    <tr>
        <td class="p-0">
            <h3 class="mb-1 text-white">Nilai Saya &mdash; <?= e($course['name'] ?? 'Praktikum Jaringan Komputer') ?></h3>
            <span class="text-white-50 small">Rincian nilai per komponen penilaian dan akumulasi poin keaktifan.</span>
        </td>
        <td class="p-0 text-end">
            <a href="/dashboard" class="btn btn-outline-light btn-sm">&larr; Dashboard</a>
        </td>
    </tr>
</table>

<section id="nilai" class="mb-4">
    <div class="card">
        <div class="card-header fw-semibold text-white">Nilai per Komponen</div>
        <div class="card-body p-0">
            <?php if (empty($grades)): ?>
                <p class="text-white-50 small p-4 mb-0 text-center">Komponen penilaian belum tersedia.</p>
            <?php else: ?>
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead>
                        <tr class="small text-white-50">
                            <th class="ps-3">Komponen Penilaian</th>
                            <th class="text-center" style="width: 18%;">Bobot (%)</th>
                            <th class="pe-3 text-end" style="width: 18%;">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $row): ?>
                            <tr>
                                <td class="ps-3 fw-semibold text-white"><?= e($row['name']) ?></td>
                                <td class="text-center font-monospace text-info"><?= number_format((float) $row['weight'], 2) ?>%</td>
                                <td class="pe-3 text-end font-monospace text-white">
                                    <?= $row['score'] !== null ? number_format((float) $row['score'], 2) : '<span class="text-white-50">Belum dinilai</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="ringkasan">
    <div class="card" style="max-width: 480px;">
        <div class="card-header fw-semibold text-white">Ringkasan Capaian</div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0 align-middle">
                <tr>
                    <td class="ps-3 text-white-50">Total Poin Keaktifan</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-info"><?= $totalPoints ?> Poin</td>
                </tr>
                <tr>
                    <td class="ps-3 text-white-50">Akumulasi Nilai Akhir</td>
                    <td class="pe-3 text-end font-monospace fw-bold text-white">
                        <?= $finalGrade !== null ? number_format((float) $finalGrade, 2) : '-' ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>