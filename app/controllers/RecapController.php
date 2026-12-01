<?php

class RecapController
{
    private function requireStaff(): void
    {
        if (empty($_SESSION['user'])) {
            redirect('/login');
        }
        $role = $_SESSION['user']['role'] ?? '';
        if (!in_array($role, ['admin', 'aslab'], true)) {
            http_response_code(403);
            die('Akses ditolak.');
        }
    }

    public function course(): void
    {
        $this->requireStaff();

        $course   = Course::getActive();
        $data     = $course ? Recap::buildCourseRecap((int) $course['id']) : ['sessions' => [], 'rows' => []];
        $sessions = $data['sessions'];
        $rows     = $data['rows'];

        require BASE_PATH . '/app/views/recap/index.php';
    }

    public function export(): void
    {
        $this->requireStaff();

        $course   = Course::getActive();
        $data     = $course ? Recap::buildCourseRecap((int) $course['id']) : ['sessions' => [], 'rows' => []];
        $sessions = $data['sessions'];
        $rows     = $data['rows'];

        $filename = 'rekap-praktikum-jarkom-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        // BOM UTF-8 agar Excel membaca karakter dengan rapi
        fwrite($out, "\xEF\xBB\xBF");

        $headers = ['NIM', 'Nama Praktikan'];
        foreach ($sessions as $s) {
            $headers[] = 'P' . (int) $s['session_number'];
        }
        array_push($headers, 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Total Poin', 'Nilai Akhir');
        fputcsv($out, $headers);

        foreach ($rows as $row) {
            $line = [$row['username'], $row['name']];
            foreach ($sessions as $s) {
                $st = $row['per_session'][(int) $s['id']] ?? '-';
                $line[] = strtoupper($st === '-' ? '-' : $st[0]);
            }
            array_push(
                $line,
                (int) $row['hadir'],
                (int) $row['izin'],
                (int) $row['sakit'],
                (int) $row['alpa'],
                (int) $row['total_points'],
                number_format((float) $row['final_grade'], 2, '.', '')
            );
            fputcsv($out, $line);
        }

        fclose($out);
        exit;
    }

    public function mine(): void
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            http_response_code(403);
            die('Akses ditolak.');
        }

        $course    = Course::getActive();
        $studentId = (int) $_SESSION['user']['id'];
        $records   = $course ? Attendance::historyByStudent((int) $course['id'], $studentId) : [];

        $summary = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];
        foreach ($records as $r) {
            $st = $r['status'] ?? '';
            if (isset($summary[$st])) {
                $summary[$st]++;
            }
        }

        require BASE_PATH . '/app/views/mahasiswa/recap.php';
    }
}