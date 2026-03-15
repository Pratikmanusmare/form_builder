<?php

namespace App\Models;

use App\Database;
use PDO;

class FormModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM forms ORDER BY created_at DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM forms WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        return $form ?: null;
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM forms WHERE public_slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        return $form ?: null;
    }

    public function create(string $name, string $description, string $slug): int
    {
        $stmt = $this->db->prepare('INSERT INTO forms (name, description, public_slug) VALUES (:name, :description, :slug)');
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'slug' => $slug,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $description, string $slug): bool
    {
        $stmt = $this->db->prepare('UPDATE forms SET name = :name, description = :description, public_slug = :slug WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description,
            'slug' => $slug,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM forms WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
