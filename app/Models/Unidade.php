<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Representa unidades administrativas (órgãos/entidades) vinculadas às secretarias.
 * Fornece helpers de busca e mapeamento para uso em formulários e filtros.
 */
final class Unidade
{
    public static function listAll(): array
    {
        return DB::query(
            'SELECT u.*, sec.name AS secretaria_name, s.name AS setor_name
             FROM unidades u
             LEFT JOIN secretarias sec ON sec.id = u.secretaria_id
             LEFT JOIN setores s ON s.id = u.setor_id
             ORDER BY u.name'
        )->fetchAll();
    }

    public static function listBySetor(int $setorId): array
    {
        return DB::query('SELECT * FROM unidades WHERE setor_id = :id ORDER BY name', ['id' => $setorId])->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $row = DB::query('SELECT * FROM unidades WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO unidades (secretaria_id, setor_id, name, type, is_active)
             VALUES (:secretaria_id, :setor_id, :name, :type, :active)',
            [
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'name' => trim((string)$data['name']),
                'type' => trim((string)($data['type'] ?? '')),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE unidades
             SET secretaria_id = :secretaria_id,
                 setor_id = :setor_id,
                 name = :name,
                 type = :type,
                 is_active = :active
             WHERE id = :id',
            [
                'id' => $id,
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'name' => trim((string)$data['name']),
                'type' => trim((string)($data['type'] ?? '')),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
    }
}

