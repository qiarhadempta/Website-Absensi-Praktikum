<?php

class Recap
{
    public static function buildCourseRecap(int $courseId): array
    {
        $sessions   = LabSession::allByCourse($courseId);
        $students   = Attendance::enrolledStudents($courseId);
        $components = Grade::componentsByCourse($courseId);
        $scoreMap   = Grade::scoreMatrixByCourse($courseId);

        $pdo = Database::getConnection();

        // Ambil seluruh catatan kehadiran pada praktikum aktif
        $attStmt = $pdo->prepare(
            'SELECT a.session_id, a.user_id, a.status
             FROM attendances a
             JOIN lab_sessions s ON s.id = a.session_id
             WHERE s.course_id = :cid'
        );
        $attStmt->execute(['cid' => $courseId]);
        $attMap = [];
        foreach ($attStmt->fetchAll() as $a) {
            $attMap[(int) $a['user_id']][(int) $a['session_id']] = $a['status'];
        }

        // Ambil total poin keaktifan per praktikan
        $ptsStmt = $pdo->prepare(
            'SELECT user_id, COALESCE(SUM(points), 0) AS total_points
             FROM activity_points
             WHERE course_id = :cid
             GROUP BY user_id'
        );
        $ptsStmt->execute(['cid' => $courseId]);
        $ptsMap = [];
        foreach ($ptsStmt->fetchAll() as $p) {
            $ptsMap[(int) $p['user_id']] = (int) $p['total_points'];
        }

        $rows = [];
        foreach ($students as $st) {
            $uid     = (int) $st['id'];
            $perSess = [];
            $counts  = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

            foreach ($sessions as $s) {
                $sid = (int) $s['id'];
                if (isset($attMap[$uid][$sid])) {
                    $status = $attMap[$uid][$sid];
                    $perSess[$sid] = $status;
                    if (isset($counts[$status])) {
                        $counts[$status]++;
                    }
                } elseif (($s['status'] ?? '') === 'closed') {
                    $perSess[$sid] = 'alpa';
                    $counts['alpa']++;
                } else {
                    $perSess[$sid] = '-';
                }
            }

            $finalGrade = 0.0;
            foreach ($components as $c) {
                $cid = (int) $c['id'];
                if (isset($scoreMap[$uid][$cid])) {
                    $finalGrade += ((float) $scoreMap[$uid][$cid]) * ((float) $c['weight'] / 100.0);
                }
            }

            $rows[] = [
                'id'           => $uid,
                'username'     => $st['username'],
                'name'         => $st['name'],
                'per_session'  => $perSess,
                'hadir'        => $counts['hadir'],
                'izin'         => $counts['izin'],
                'sakit'        => $counts['sakit'],
                'alpa'         => $counts['alpa'],
                'total_points' => $ptsMap[$uid] ?? 0,
                'final_grade'  => $finalGrade,
            ];
        }

        return [
            'sessions' => $sessions,
            'rows'     => $rows,
        ];
    }
}