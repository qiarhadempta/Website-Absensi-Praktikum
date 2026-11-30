<?php

class LabSessionController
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
        $sessions = $course ? LabSession::allByCourse((int) $course['id']) : [];
        $success  = $_SESSION['flash_success'] ?? null;
        $error    = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require BASE_PATH . '/app/views/aslab/sessions/index.php';
    }

    public function form(): void
    {
        $this->requireAslab();

        $course     = Course::getActive();
        $nextNumber = $course ? LabSession::nextNumber((int) $course['id']) : 1;
        $errors     = $_SESSION['flash_errors'] ?? [];
        $old        = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_errors'], $_SESSION['flash_old']);

        require BASE_PATH . '/app/views/aslab/sessions/form.php';
    }

    public function save(): void
    {
        $this->requireAslab();
        verify_csrf();

        $course = Course::getActive();
        $number = (int) ($_POST['number'] ?? 0);
        $date   = trim($_POST['date'] ?? '');
        $note   = trim($_POST['note'] ?? '');

        $errors = [];
        if (!$course) {
            $errors[] = 'Belum ada praktikum aktif yang dikonfigurasi oleh Dosen Pengampu.';
        }
        if ($number <= 0) {
            $errors[] = 'Nomor pertemuan harus lebih dari 0.';
        }
        if ($date === '') {
            $errors[] = 'Tanggal pertemuan wajib diisi.';
        }
        if ($course && $number > 0 && LabSession::numberExists((int) $course['id'], $number)) {
            $errors[] = "Pertemuan ke-{$number} sudah pernah dibuat.";
        }

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['flash_old']    = ['number' => $number, 'date' => $date, 'note' => $note];
            redirect('/aslab/sessions/form');
        }

        $newId = LabSession::create((int) $course['id'], $number, $date, $note);
        $_SESSION['flash_success'] = "Sesi Pertemuan {$number} berhasil dibuat.";
        redirect('/aslab/sessions/show?id=' . $newId);
    }

    public function show(): void
    {
        $this->requireAslab();

        $id      = (int) ($_GET['id'] ?? 0);
        $session = $id > 0 ? LabSession::findById($id) : null;
        if (!$session) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }

        $course       = Course::getActive();
        $attendances  = Attendance::bySession($id);
        $initialToken = ($session['status'] === 'open') ? LabSession::generateToken($session['token_secret']) : '------';
        $success      = $_SESSION['flash_success'] ?? null;
        $error        = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require BASE_PATH . '/app/views/aslab/sessions/show.php';
    }

    public function open(): void
    {
        $this->requireAslab();
        verify_csrf();

        $id      = (int) ($_POST['id'] ?? 0);
        $session = $id > 0 ? LabSession::findById($id) : null;
        if ($session) {
            LabSession::open($id, (int) $_SESSION['user']['id']);
            $_SESSION['flash_success'] = 'Sesi presensi dibuka. Token dinamis aktif.';
        }
        redirect('/aslab/sessions/show?id=' . $id);
    }

    public function close(): void
    {
        $this->requireAslab();
        verify_csrf();

        $id      = (int) ($_POST['id'] ?? 0);
        $session = $id > 0 ? LabSession::findById($id) : null;
        if ($session) {
            LabSession::close($id);
            $_SESSION['flash_success'] = 'Sesi presensi berhasil ditutup.';
        }
        redirect('/aslab/sessions/show?id=' . $id);
    }

    public function token(): void
    {
        $this->requireAslab();
        header('Content-Type: application/json');

        $id      = (int) ($_GET['id'] ?? 0);
        $session = $id > 0 ? LabSession::findById($id) : null;

        if (!$session || $session['status'] !== 'open') {
            http_response_code(400);
            echo json_encode(['error' => 'Sesi tidak terbuka']);
            return;
        }

        echo json_encode([
            'token'     => LabSession::generateToken($session['token_secret']),
            'remaining' => LabSession::remainingSeconds(),
        ]);
    }
}