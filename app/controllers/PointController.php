<?php

class PointController
{
    private function requireAslab(): void
    {
        if (empty($_SESSION['user'])) {
            redirect('/login');
        }
        if (($_SESSION['user']['role'] ?? '') !== 'aslab') {
            http_response_code(403);
            die('Akses ditolak. Halaman ini khusus Asisten Laboratorium.');
        }
    }

    public function index(): void
    {
        $this->requireAslab();

        $course   = Course::getActive();
        $cid      = $course ? (int) $course['id'] : 0;
        $students = $cid > 0 ? Attendance::enrolledStudents($cid) : [];
        $logs     = $cid > 0 ? ActivityPoint::logsByCourse($cid) : [];

        $success = $_SESSION['flash_success'] ?? null;
        $errors  = $_SESSION['flash_errors'] ?? [];
        $old     = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_success'], $_SESSION['flash_errors'], $_SESSION['flash_old']);

        require BASE_PATH . '/app/views/points/index.php';
    }

    public function store(): void
    {
        $this->requireAslab();
        verify_csrf();

        $course    = Course::getActive();
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $points    = (int) ($_POST['points'] ?? 0);
        $note      = trim($_POST['note'] ?? '');

        $errors = [];
        if (!$course) {
            $errors[] = 'Praktikum aktif belum dikonfigurasi.';
        }
        if ($studentId <= 0) {
            $errors[] = 'Pilih praktikan terlebih dahulu.';
        }
        if ($points <= 0) {
            $errors[] = 'Jumlah poin minimal 1.';
        }
        if ($note === '') {
            $errors[] = 'Keterangan aktivitas wajib diisi.';
        }

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['flash_old']    = [
                'student_id' => $studentId,
                'points'     => $points,
                'note'       => $note,
            ];
            redirect('/points');
        }

        ActivityPoint::create((int) $course['id'], $studentId, $points, $note, (int) $_SESSION['user']['id']);
        $_SESSION['flash_success'] = 'Poin keaktifan berhasil ditambahkan.';
        redirect('/points');
    }
}