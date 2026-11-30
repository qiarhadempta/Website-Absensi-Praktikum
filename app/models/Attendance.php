<?php

class Attendance
{
    public static function bySession(int $sessionId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT a.*, u.username, u.name
             FROM attendances a
             JOIN users u ON u.id = a.user_id
             WHERE a.session_id = :sid
             ORDER BY u.username ASC'
        );
        $stmt->execute(['sid' => $sessionId]);
        return $stmt->fetchAll();
    }

    public static function existsForUser(int $sessionId, int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM attendances WHERE session_id = :sid AND user_id = :uid');
        $stmt->execute(['sid' => $sessionId, 'uid' => $userId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function recordToken(int $sessionId, int $userId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO attendances (session_id, user_id, status, source, recorded_by)
             VALUES (:sid, :uid, 'hadir', 'token', :uid2)"
        );
        $stmt->execute([
            'sid'  => $sessionId,
            'uid'  => $userId,
            'uid2' => $userId,
        ]);
    }

    public static function upsertManual(int $sessionId, int $studentId, string $status, string $reason, int $aslabId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO attendances (session_id, user_id, status, source, reason, recorded_by, recorded_at)
             VALUES (:sid, :uid, :status, 'manual', :reason, :by, NOW())
             ON DUPLICATE KEY UPDATE
               status = VALUES(status),
               source = 'manual',
               reason = VALUES(reason),
               recorded_by = VALUES(recorded_by),
               recorded_at = NOW()"
        );
        $stmt->execute([
            'sid'    => $sessionId,
            'uid'    => $studentId,
            'status' => $status,
            'reason' => $reason,
            'by'     => $aslabId,
        ]);
    }

    public static function historyByStudent(int $courseId, int $studentId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT s.session_number, s.session_date, s.note,
                    COALESCE(a.status, IF(s.status = 'closed', 'alpa', 'belum')) AS status,
                    a.recorded_at
             FROM lab_sessions s
             LEFT JOIN attendances a ON a.session_id = s.id AND a.user_id = :uid
             WHERE s.course_id = :cid
             ORDER BY s.session_number ASC"
        );
        $stmt->execute(['uid' => $studentId, 'cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public static function enrolledStudents(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT u.id, u.username, u.name
             FROM enrollments e
             JOIN users u ON u.id = e.user_id
             WHERE e.course_id = :cid AND u.is_active = 1
             ORDER BY u.username ASC"
        );
        $stmt->execute(['cid' => $courseId]);
        return $stmt->fetchAll();
    }
}