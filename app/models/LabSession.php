<?php

class LabSession
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Tanpa 0/O/1/I agar mudah dibaca di proyektor
    private const INTERVAL = 15;

    public static function generateToken(string $secret, ?int $slot = null): string
    {
        $slot = $slot ?? (int) floor(time() / self::INTERVAL);
        $hash = hash_hmac('sha256', (string) $slot, $secret, true);
        $len  = strlen(self::ALPHABET);
        $code = '';

        for ($i = 0; $i < 6; $i++) {
            $code .= self::ALPHABET[ord($hash[$i]) % $len];
        }
        return $code;
    }

    public static function verifyToken(string $secret, string $inputCode): bool
    {
        $normalized = strtoupper(trim($inputCode));
        if (strlen($normalized) !== 6) {
            return false;
        }

        $currentSlot = (int) floor(time() / self::INTERVAL);
        // Terima slot saat ini atau 1 slot sebelumnya (toleransi pergantian detik di jaringan)
        return hash_equals(self::generateToken($secret, $currentSlot), $normalized)
            || hash_equals(self::generateToken($secret, $currentSlot - 1), $normalized);
    }

    public static function remainingSeconds(): int
    {
        return self::INTERVAL - (time() % self::INTERVAL);
    }

    public static function allByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM lab_sessions WHERE course_id = :cid ORDER BY session_number ASC');
        $stmt->execute(['cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public static function openSessionsByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM lab_sessions WHERE course_id = :cid AND status = 'open' ORDER BY session_number ASC");
        $stmt->execute(['cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM lab_sessions WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function nextNumber(int $courseId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COALESCE(MAX(session_number), 0) + 1 FROM lab_sessions WHERE course_id = :cid');
        $stmt->execute(['cid' => $courseId]);
        return (int) $stmt->fetchColumn();
    }

    public static function numberExists(int $courseId, int $number): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM lab_sessions WHERE course_id = :cid AND session_number = :num');
        $stmt->execute(['cid' => $courseId, 'num' => $number]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function create(int $courseId, int $number, string $date, ?string $note): int
    {
        $pdo = Database::getConnection();
        $secret = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare(
            "INSERT INTO lab_sessions (course_id, session_number, session_date, note, token_secret, status)
             VALUES (:cid, :num, :dt, :note, :secret, 'draft')"
        );
        $stmt->execute([
            'cid'    => $courseId,
            'num'    => $number,
            'dt'     => $date,
            'note'   => $note !== '' ? $note : null,
            'secret' => $secret,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function open(int $id, int $aslabId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "UPDATE lab_sessions SET status = 'open', opened_by = :uid, opened_at = NOW(), closed_at = NULL WHERE id = :id"
        );
        $stmt->execute(['uid' => $aslabId, 'id' => $id]);
    }

    public static function close(int $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE lab_sessions SET status = 'closed', closed_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}