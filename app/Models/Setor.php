<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Setor dentro de uma secretaria — unidades organizacionais menores.
 * Usa-se para filtrar e atribuir demandas a áreas específicas.
 */
final class Setor
{
    public static function listAll(): array
    {
        return DB::query(
            'SELECT s.*, sec.name AS secretaria_name, u.name AS responsible_name
             FROM setores s
             JOIN secretarias sec ON sec.id = s.secretaria_id
             LEFT JOIN users u ON u.id = s.responsible_user_id
             ORDER BY sec.name, s.name'
        )->fetchAll();
    }

    public static function listBySecretaria(int $secretariaId): array
    {
        return DB::query(
            'SELECT * FROM setores WHERE secretaria_id = :id ORDER BY name',
            ['id' => $secretariaId]
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $row = DB::query('SELECT * FROM setores WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO setores (secretaria_id, name, responsible_user_id, email, phone, address_full, latitude, longitude, is_active)
             VALUES (:secretaria_id, :name, :responsible_user_id, :email, :phone, :address_full, :latitude, :longitude, :active)',
            [
                'secretaria_id' => (int)$data['secretaria_id'],
                'name' => trim((string)$data['name']),
                'responsible_user_id' => $data['responsible_user_id'] !== '' ? (int)$data['responsible_user_id'] : null,
                'email' => trim((string)($data['email'] ?? '')) !== '' ? trim((string)$data['email']) : null,
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'latitude' => ($data['latitude'] ?? '') !== '' ? (float)$data['latitude'] : null,
                'longitude' => ($data['longitude'] ?? '') !== '' ? (float)$data['longitude'] : null,
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE setores
             SET secretaria_id = :secretaria_id,
                 name = :name,
                 responsible_user_id = :responsible_user_id,
                 email = :email,
                 phone = :phone,
                 address_full = :address_full,
                 latitude = :latitude,
                 longitude = :longitude,
                 is_active = :active
             WHERE id = :id',
            [
                'id' => $id,
                'secretaria_id' => (int)$data['secretaria_id'],
                'name' => trim((string)$data['name']),
                'responsible_user_id' => $data['responsible_user_id'] !== '' ? (int)$data['responsible_user_id'] : null,
                'email' => trim((string)($data['email'] ?? '')) !== '' ? trim((string)$data['email']) : null,
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'latitude' => ($data['latitude'] ?? '') !== '' ? (float)$data['latitude'] : null,
                'longitude' => ($data['longitude'] ?? '') !== '' ? (float)$data['longitude'] : null,
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
    }
}
