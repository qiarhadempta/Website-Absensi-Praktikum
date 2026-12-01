<?php

class AuditLog
{
    public static function record(?int $userId, string $category, string $action, string $description): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare(
                'INSERT INTO audit_logs (user_id, category, action, description)
                 VALUES (:uid, :cat, :act, :desc)'
            );
            $stmt->execute([
                'uid'  => $userId,
                'cat'  => $category,
                'act'  => $action,
                'desc' => $description,
            ]);
        } catch (Throwable $e) {
            // Jangan gagalkan transaksi utama jika pencatatan log bermasalah
        }
    }

    public static function latest(?string $category = null, int $limit = 100): array
    {
        $pdo = Database::getConnection();
        if ($category !== null && $category !== '') {
            $stmt = $pdo->prepare(
                'SELECT al.*, u.username, u.name
                 FROM audit_logs al
                 LEFT JOIN users u ON u.id = al.user_id
                 WHERE al.category = :cat
                 ORDER BY al.created_at DESC, al.id DESC
                 LIMIT ' . (int) $limit
            );
            $stmt->execute(['cat' => $category]);
            return $stmt->fetchAll();
        }

        $stmt = $pdo->query(
            'SELECT al.*, u.username, u.name
             FROM audit_logs al
             LEFT JOIN users u ON u.id = al.user_id
             ORDER BY al.created_at DESC, al.id DESC
             LIMIT ' . (int) $limit
        );
        return $stmt->fetchAll();
    }
}