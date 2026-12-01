<?php

class Grade
{
    public static function componentsByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM grade_components WHERE course_id = :cid ORDER BY id ASC');
        $stmt->execute(['cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public static function createComponent(int $courseId, string $name, float $weight): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO grade_components (course_id, name, weight) VALUES (:cid, :name, :weight)');
        $stmt->execute([
            'cid'    => $courseId,
            'name'   => $name,
            'weight' => $weight,
        ]);
    }

    public static function deleteComponent(int $componentId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM grade_components WHERE id = :id');
        $stmt->execute(['id' => $componentId]);
    }

    public static function scoreMatrixByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT g.user_id, g.component_id, g.score
             FROM grades g
             JOIN grade_components gc ON gc.id = g.component_id
             WHERE gc.course_id = :cid'
        );
        $stmt->execute(['cid' => $courseId]);

        $matrix = [];
        foreach ($stmt->fetchAll() as $row) {
            $matrix[(int) $row['user_id']][(int) $row['component_id']] = $row['score'];
        }
        return $matrix;
    }

    public static function saveBulk(array $gradeInput, int $aslabId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO grades (component_id, user_id, score, updated_by)
             VALUES (:cid, :uid, :score, :by)
             ON DUPLICATE KEY UPDATE score = VALUES(score), updated_by = VALUES(updated_by)'
        );

        foreach ($gradeInput as $studentId => $components) {
            if (!is_array($components)) {
                continue;
            }
            foreach ($components as $componentId => $rawScore) {
                $trimmed = trim((string) $rawScore);
                if ($trimmed === '') {
                    continue;
                }
                $score = max(0.0, min(100.0, (float) $trimmed));
                $stmt->execute([
                    'cid'   => (int) $componentId,
                    'uid'   => (int) $studentId,
                    'score' => $score,
                    'by'    => $aslabId,
                ]);
            }
        }
    }

    public static function studentGrades(int $courseId, int $studentId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT gc.id, gc.name, gc.weight, g.score
             FROM grade_components gc
             LEFT JOIN grades g ON g.component_id = gc.id AND g.user_id = :uid
             WHERE gc.course_id = :cid
             ORDER BY gc.id ASC'
        );
        $stmt->execute(['uid' => $studentId, 'cid' => $courseId]);
        return $stmt->fetchAll();
    }
}