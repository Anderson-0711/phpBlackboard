<?php

declare(strict_types= 1);

namespace App\Models;

use App\Core\Database;

final class Project
{
    public function all(): array
    {
        $sql = 'SELECT projects.*, clients.name AS client_name
        FROM projects
        INNER JOIN clients ON clients.id = projects.client_id
        ORDER BY projects.created_at DESC';

    return Database::getConnection()->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT projects.*, clients.name AS client_name 
            FROM projects
            INNER JOIN clients ON clients.id = projects.client_id
            WHERE projects.id = :id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $project = $stmt->fetch();

        return $project ?: null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO projects (client_id, name, description, status, start_date, end_date,budget) 
            VALUES (:client_id, :name, :description, :status, :start_date, :end_date, :budget)';

        return Database::getConnection()->prepare($sql)->execute($this->payload($data));
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE projects
            SET client_id = :client_id, name = :name, description = :description, 
                status = :status, start_date = :start_date, end_date =:end_date, budget = :budget
            WHERE id = :id';
        $payload = $this->payload($data);
        $payload['id'] = $id;

        return Database::getConnection()->prepare($sql)->execute($payload);
    }

    private function payload(array $data): array
    {
        return [
            'client_id' => (int) ($data['client_id'] ?? 0),
            'name' => trim($data['name'] ?? ''), 
            'description' => trim($data['description'] ?? ''), 
            'status' => trim($data['status'] ?? 'Planificado'), 
            'start_date' => $data['start_date'] ?: null,
            'end_date' => $data['end_date'] ?: null,
            'budget'=> (float)($data['budget'] ?? 0),
        ];
    }
}