<?php

namespace App\Models;

use App\Database;
use PDO;

class FieldModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getByFormId(int $formId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM fields WHERE form_id = :form_id ORDER BY sort_order ASC, id ASC');
        $stmt->execute(['form_id' => $formId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $formId, string $type, string $label, ?string $placeholder, bool $required, ?string $optionsJson, int $sortOrder = 0): int
    {
        $stmt = $this->db->prepare('INSERT INTO fields (form_id, type, label, placeholder, required, options_json, sort_order) VALUES (:form_id, :type, :label, :placeholder, :required, :options_json, :sort_order)');
        $stmt->execute([
            'form_id' => $formId,
            'type' => $type,
            'label' => $label,
            'placeholder' => $placeholder,
            'required' => $required ? 1 : 0,
            'options_json' => $optionsJson,
            'sort_order' => $sortOrder,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $label, ?string $placeholder, bool $required, ?string $optionsJson, int $sortOrder): bool
    {
        $stmt = $this->db->prepare('UPDATE fields SET label = :label, placeholder = :placeholder, required = :required, options_json = :options_json, sort_order = :sort_order WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'label' => $label,
            'placeholder' => $placeholder,
            'required' => $required ? 1 : 0,
            'options_json' => $optionsJson,
            'sort_order' => $sortOrder,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM fields WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM fields WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $field = $stmt->fetch(PDO::FETCH_ASSOC);
        return $field ?: null;
    }

    public function swapSortOrder(int $fieldId, int $otherFieldId): bool
    {
        $field = $this->getById($fieldId);
        $other = $this->getById($otherFieldId);

        if (!$field || !$other) {
            return false;
        }

        $stmt = $this->db->prepare('UPDATE fields SET sort_order = :sort_order WHERE id = :id');
        $this->db->beginTransaction();
        $ok = $stmt->execute(['sort_order' => $other['sort_order'], 'id' => $fieldId]);
        $ok = $ok && $stmt->execute(['sort_order' => $field['sort_order'], 'id' => $otherFieldId]);
        if ($ok) {
            $this->db->commit();
            return true;
        }

        $this->db->rollBack();
        return false;
    }

    public function getNeighbor(int $formId, int $currentSortOrder, string $direction): ?array
    {
        if (!in_array($direction, ['up', 'down'], true)) {
            return null;
        }

        if ($direction === 'up') {
            $stmt = $this->db->prepare('SELECT * FROM fields WHERE form_id = :form_id AND sort_order < :sort_order ORDER BY sort_order DESC LIMIT 1');
        } else {
            $stmt = $this->db->prepare('SELECT * FROM fields WHERE form_id = :form_id AND sort_order > :sort_order ORDER BY sort_order ASC LIMIT 1');
        }

        $stmt->execute(['form_id' => $formId, 'sort_order' => $currentSortOrder]);
        $neighbor = $stmt->fetch(PDO::FETCH_ASSOC);
        return $neighbor ?: null;
    }
}
