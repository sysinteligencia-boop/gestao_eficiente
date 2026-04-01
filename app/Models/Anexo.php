<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Model para anexos de demandas (arquivos enviados pelos usuários).
 */
final class Anexo
{
    /** Lista anexos vinculados a uma demanda. */
    public static function listByDemanda(int $demandaId): array
    {
        return DB::query(
            'SELECT a.id, a.demanda_id, a.user_id, u.name AS user_name,
                    a.original_name, a.stored_name, a.mime_type, a.size_bytes, a.created_at
             FROM anexos a
             JOIN users u ON u.id = a.user_id
             WHERE a.demanda_id = :id
             ORDER BY a.created_at ASC',
            ['id' => $demandaId]
        )->fetchAll();
    }

    /** Registra novo anexo e retorna seu id. */
    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO anexos (demanda_id, user_id, original_name, stored_name, mime_type, size_bytes, created_at)
             VALUES (:demanda_id, :user_id, :original_name, :stored_name, :mime_type, :size_bytes, NOW())',
            [
                'demanda_id' => (int)$data['demanda_id'],
                'user_id' => (int)$data['user_id'],
                'original_name' => (string)$data['original_name'],
                'stored_name' => (string)$data['stored_name'],
                'mime_type' => (string)$data['mime_type'],
                'size_bytes' => (int)$data['size_bytes'],
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }
}

