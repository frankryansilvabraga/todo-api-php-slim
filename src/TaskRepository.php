<?php

declare(strict_types=1);

namespace App;

use PDO;

final class TaskRepository
{
    public function __construct(private PDO $db)
    {
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('CREATE TABLE IF NOT EXISTS tasks (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            title      TEXT    NOT NULL,
            done       INTEGER NOT NULL DEFAULT 0,
            created_at TEXT    NOT NULL
        )');
    }

    public function all(?bool $done = null): array
    {
        $sql = 'SELECT * FROM tasks' . ($done === null ? '' : ' WHERE done = ?') . ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($done === null ? [] : [(int) $done]);

        return array_map($this->format(...), $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    public function create(string $title, bool $done = false): array
    {
        $stmt = $this->db->prepare('INSERT INTO tasks (title, done, created_at) VALUES (?, ?, ?)');
        $stmt->execute([$title, (int) $done, gmdate('c')]);

        return $this->find((int) $this->db->lastInsertId());
    }

    public function update(int $id, ?string $title, ?bool $done): ?array
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET title = COALESCE(?, title), done = COALESCE(?, done) WHERE id = ?'
        );
        $stmt->execute([$title, $done === null ? null : (int) $done, $id]);

        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    private function format(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'title' => $row['title'],
            'done' => (bool) $row['done'],
            'created_at' => $row['created_at'],
        ];
    }
}
