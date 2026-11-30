<?php

class ActivityPoint
{
    public static function create(int $courseId, int $studentId, int $points, string $note, int $aslabId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO activity_points (course_id, user_id, points, note, recorded_by)
             VALUES (:cid, :uid, :pts, :note, :by)'
        );
        $stmt->execute([
            'cid'  => $courseId,
            'uid'  => $studentId,
            'pts'  => $points,
            'note' => $note,
            'by'   => $aslabId,
        ]);
    }

    public static function logsByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT ap.*, u.username, u.name, a.name AS aslab_name
             FROM activity_points ap
             JOIN users u ON u.id = ap.user_id
             LEFT JOIN users a ON a.id = ap.recorded_by
             WHERE ap.course_id = :cid
             ORDER BY ap.created_at DESC, ap.id DESC'
        );
        $stmt->execute(['cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public static function totalByStudent(int $courseId, int $studentId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT COALESCE(SUM(points), 0) FROM activity_points WHERE course_id = :cid AND user_id = :uid'
        );
        $stmt->execute(['cid' => $courseId, 'uid' => $studentId]);
        return (int) $stmt->fetchColumn();
    }
}