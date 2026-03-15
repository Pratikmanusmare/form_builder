<?php

namespace App\Models;

use App\Database;
use PDO;

class SubmissionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $formId, ?string $ipAddress, ?string $userAgent): int
    {
        $stmt = $this->db->prepare('INSERT INTO submissions (form_id, ip_address, user_agent) VALUES (:form_id, :ip_address, :user_agent)');
        $stmt->execute([
            'form_id' => $formId,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getByFormId(int $formId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM submissions WHERE form_id = :form_id ORDER BY submitted_at DESC');
        $stmt->execute(['form_id' => $formId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM submissions WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $submission = $stmt->fetch(PDO::FETCH_ASSOC);
        return $submission ?: null;
    }
}
