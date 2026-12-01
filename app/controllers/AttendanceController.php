<?php

class AttendanceController
{
    public function manualForm(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'aslab') {
            http_response_code(403);
            die('Akses ditolak.');
        }

        $sessionId = (int) ($_GET['session_id'] ?? 0);
        $session   = $sessionId > 0 ? LabSession::findById($sessionId) : null;
        if (!$session) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }

        $students = Attendance::enrolledStudents((int) $session['course_id']);
        $errors   = $_SESSION['flash_errors'] ?? [];
        $old      = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_errors'], $_SESSION['flash_old']);

        require BASE_PATH . '/app/views/aslab/attendance/manual.php';
    }

    public function manualSave(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'aslab') {
            http_response_code(403);
            die('Akses ditolak.');
        }
        verify_csrf();

        $sessionId = (int) ($_POST['session_id'] ?? 0);
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $status    = $_POST['status'] ?? '';
        $reason    = trim($_POST['reason'] ?? '');

        $errors = [];
        if ($studentId <= 0) {
            $errors[] = 'Pilih praktikan terlebih dahulu.';
        }
        if (!in_array($status, ['hadir', 'izin', 'sakit', 'alpa'], true)) {
            $errors[] = 'Status kehadiran tidak valid.';
        }
        if ($reason === '') {
            $errors[] = 'Alasan perubahan manual wajib diisi.';
        }

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['flash_old']    = [
                'student_id' => $studentId,
                'status'     => $status,
                'reason'     => $reason,
            ];
            redirect('/aslab/attendance/manual?session_id=' . $sessionId);
        }

        Attendance::upsertManual($sessionId, $studentId, $status, $reason, (int) $_SESSION['user']['id']);
        AuditLog::record(
            (int) $_SESSION['user']['id'],
            'presensi',
            'Koreksi Presensi Manual',
            "Sesi ID #{$sessionId}, Praktikan ID #{$studentId} diubah ke '{$status}' ({$reason})"
        );

        $_SESSION['flash_success'] = 'Koreksi presensi manual berhasil disimpan.';
        redirect('/aslab/sessions/show?id=' . $sessionId);
    }

    public function studentPage(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            http_response_code(403);
            die('Akses ditolak.');
        }

        $course       = Course::getActive();
        $studentId    = (int) $_SESSION['user']['id'];
        $openSessions = $course ? LabSession::openSessionsByCourse((int) $course['id']) : [];
        $history      = $course ? Attendance::historyByStudent((int) $course['id'], $studentId) : [];

        $success = $_SESSION['flash_success'] ?? null;
        $error   = $_SESSION['flash_error'] ?? null;
        $old     = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['flash_old']);

        require BASE_PATH . '/app/views/mahasiswa/attendance.php';
    }

    public function submit(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            http_response_code(403);
            die('Akses ditolak.');
        }
        verify_csrf();

        $studentId = (int) $_SESSION['user']['id'];
        $sessionId = (int) ($_POST['session_id'] ?? 0);
        $code      = trim($_POST['code'] ?? '');

        $session = $sessionId > 0 ? LabSession::findById($sessionId) : null;
        if (!$session || $session['status'] !== 'open') {
            $_SESSION['flash_error'] = 'Sesi presensi sudah ditutup atau tidak valid.';
            redirect('/mahasiswa/attendance');
        }

        if (Attendance::existsForUser($sessionId, $studentId)) {
            $_SESSION['flash_error'] = 'Kamu sudah tercatat hadir pada pertemuan ini.';
            redirect('/mahasiswa/attendance');
        }

        if (!LabSession::verifyToken($session['token_secret'], $code)) {
            $_SESSION['flash_error'] = 'Kode token salah atau sudah kedaluwarsa. Periksa kembali layar Aslab.';
            $_SESSION['flash_old']   = ['session_id' => $sessionId, 'code' => $code];
            redirect('/mahasiswa/attendance');
        }

        Attendance::recordToken($sessionId, $studentId);
        $_SESSION['flash_success'] = "Presensi Pertemuan {$session['session_number']} berhasil dicatat!";
        redirect('/mahasiswa/attendance');
    }
}