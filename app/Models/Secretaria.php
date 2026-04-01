<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Secretaria/órgão público responsável por um conjunto de demandas.
 * Contém métodos para listagem, permissões e mapeamento para rotas de despacho.
 */
final class Secretaria
{
    public static function listAll(): array
    {
        return DB::query(
            'SELECT sec.*, u.name AS secretary_name, u.email AS secretary_email, u.phone AS secretary_phone
             FROM secretarias sec
             LEFT JOIN users u ON u.id = sec.secretary_user_id
             ORDER BY sec.name'
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $row = DB::query(
            'SELECT sec.*, u.name AS secretary_name, u.email AS secretary_email, u.phone AS secretary_phone
             FROM secretarias sec
             LEFT JOIN users u ON u.id = sec.secretary_user_id
             WHERE sec.id = :id
             LIMIT 1',
            ['id' => $id]
        )->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO secretarias (name, secretary_user_id, email, phone, address_full, latitude, longitude, sla_hours_default, is_active)
             VALUES (:name, :secretary_user_id, :email, :phone, :address_full, :latitude, :longitude, :sla, :active)',
            [
                'name' => trim((string)$data['name']),
                'secretary_user_id' => $data['secretary_user_id'] !== '' ? (int)$data['secretary_user_id'] : null,
                'email' => trim((string)($data['email'] ?? '')) !== '' ? trim((string)$data['email']) : null,
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'latitude' => ($data['latitude'] ?? '') !== '' ? (float)$data['latitude'] : null,
                'longitude' => ($data['longitude'] ?? '') !== '' ? (float)$data['longitude'] : null,
                'sla' => (int)($data['sla_hours_default'] ?? 48),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE secretarias
             SET name = :name,
                 secretary_user_id = :secretary_user_id,
                 email = :email,
                 phone = :phone,
                 address_full = :address_full,
                 latitude = :latitude,
                 longitude = :longitude,
                 sla_hours_default = :sla,
                 is_active = :active
             WHERE id = :id',
            [
                'id' => $id,
                'name' => trim((string)$data['name']),
                'secretary_user_id' => $data['secretary_user_id'] !== '' ? (int)$data['secretary_user_id'] : null,
                'email' => trim((string)($data['email'] ?? '')) !== '' ? trim((string)$data['email']) : null,
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'latitude' => ($data['latitude'] ?? '') !== '' ? (float)$data['latitude'] : null,
                'longitude' => ($data['longitude'] ?? '') !== '' ? (float)$data['longitude'] : null,
                'sla' => (int)($data['sla_hours_default'] ?? 48),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
    }
}
