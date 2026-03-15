<?php

namespace App\Models;

use App\Database;
use PDO;

class SubmissionValueModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $submissionId, int $fieldId, ?string $value): int
    {
        $stmt = $this->db->prepare('INSERT INTO submission_values (submission_id, field_id, value) VALUES (:submission_id, :field_id, :value)');
        $stmt->execute([
            'submission_id' => $submissionId,
            'field_id' => $fieldId,
            'value' => $value,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getBySubmissionId(int $submissionId): array
    {
        $stmt = $this->db->prepare('SELECT sv.*, f.label, f.type FROM submission_values sv JOIN fields f ON f.id = sv.field_id WHERE sv.submission_id = :submission_id ORDER BY f.sort_order ASC');
        $stmt->execute(['submission_id' => $submissionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByFormId(int $formId): array
    {
        $stmt = $this->db->prepare('SELECT sv.*, f.label, f.type, s.submitted_at FROM submission_values sv
            JOIN fields f ON f.id = sv.field_id
            JOIN submissions s ON s.id = sv.submission_id
            WHERE s.form_id = :form_id
            ORDER BY s.submitted_at DESC, f.sort_order ASC');
        $stmt->execute(['form_id' => $formId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existsForFieldValue(int $fieldId, string $value): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(1) FROM submission_values WHERE field_id = :field_id AND value = :value');
        $stmt->execute(['field_id' => $fieldId, 'value' => $value]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsForFormFieldValue(int $formId, int $fieldId, string $value): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(1)
             FROM submission_values sv
             JOIN submissions s ON s.id = sv.submission_id
             WHERE s.form_id = :form_id
               AND sv.field_id = :field_id
               AND sv.value = :value'
        );
        $stmt->execute(['form_id' => $formId, 'field_id' => $fieldId, 'value' => $value]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
