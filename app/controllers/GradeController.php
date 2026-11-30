<?php

class GradeController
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

    public function input(): void
    {
        $this->requireAslab();

        $course     = Course::getActive();
        $cid        = $course ? (int) $course['id'] : 0;
        $components = $cid > 0 ? Grade::componentsByCourse($cid) : [];
        $students   = $cid > 0 ? Attendance::enrolledStudents($cid) : [];
        $grades     = $cid > 0 ? Grade::scoreMatrixByCourse($cid) : [];

        $success = $_SESSION['flash_success'] ?? null;
        $error   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require BASE_PATH . '/app/views/grades/input.php';
    }

    public function saveInput(): void
    {
        $this->requireAslab();
        verify_csrf();

        $gradeInput = $_POST['grade'] ?? [];
        if (is_array($gradeInput)) {
            Grade::saveBulk($gradeInput, (int) $_SESSION['user']['id']);
            $_SESSION['flash_success'] = 'Nilai praktikan berhasil disimpan.';
        }
        redirect('/grades');
    }

    public function components(): void
    {
        $this->requireAslab();

        $course     = Course::getActive();
        $components = $course ? Grade::componentsByCourse((int) $course['id']) : [];
        $success    = $_SESSION['flash_success'] ?? null;
        $errors     = $_SESSION['flash_errors'] ?? [];
        $old        = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_success'], $_SESSION['flash_errors'], $_SESSION['flash_old']);

        require BASE_PATH . '/app/views/grades/components.php';
    }

    public function saveComponent(): void
    {
        $this->requireAslab();
        verify_csrf();

        $course = Course::getActive();
        $name   = trim($_POST['name'] ?? '');
        $weight = (float) ($_POST['weight'] ?? 0);

        $errors = [];
        if (!$course) {
            $errors[] = 'Praktikum aktif belum dikonfigurasi.';
        }
        if ($name === '') {
            $errors[] = 'Nama komponen wajib diisi.';
        }
        if ($weight <= 0 || $weight > 100) {
            $errors[] = 'Bobot harus antara 1% hingga 100%.';
        }

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['flash_old']    = ['name' => $name, 'weight' => $weight];
            redirect('/grades/components');
        }

        Grade::createComponent((int) $course['id'], $name, $weight);
        $_SESSION['flash_success'] = "Komponen '{$name}' berhasil ditambahkan.";
        redirect('/grades/components');
    }

    public function deleteComponent(): void
    {
        $this->requireAslab();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            Grade::deleteComponent($id);
            $_SESSION['flash_success'] = 'Komponen penilaian berhasil dihapus.';
        }
        redirect('/grades/components');
    }

    public function mine(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            http_response_code(403);
            die('Akses ditolak.');
        }

        $course      = Course::getActive();
        $cid         = $course ? (int) $course['id'] : 0;
        $studentId   = (int) $_SESSION['user']['id'];
        $grades      = $cid > 0 ? Grade::studentGrades($cid, $studentId) : [];
        $totalPoints = $cid > 0 ? ActivityPoint::totalByStudent($cid, $studentId) : 0;

        $finalGrade = null;
        if (!empty($grades)) {
            $sum = 0.0;
            foreach ($grades as $g) {
                if ($g['score'] !== null) {
                    $sum += ((float) $g['score']) * ((float) $g['weight'] / 100.0);
                }
            }
            $finalGrade = $sum;
        }

        require BASE_PATH . '/app/views/mahasiswa/grades.php';
    }
}