<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/** Model para comentários de demandas. */
final class Comentario
{
    /** Lista comentários de uma demanda ordenados por data. */
    public static function listByDemanda(int $demandaId): array
    {
        return DB::query(
            'SELECT c.id, c.demanda_id, c.user_id, u.name AS user_name, r.`key` AS role_key,
                    c.message, c.created_at
             FROM comentarios c
             JOIN users u ON u.id = c.user_id
             JOIN roles r ON r.id = u.role_id
             WHERE c.demanda_id = :id
             ORDER BY c.created_at ASC',
            ['id' => $demandaId]
        )->fetchAll();
    }

    /** Insere comentário na demanda e retorna id. */
    public static function create(int $demandaId, int $userId, string $message): int
    {
        DB::query(
            'INSERT INTO comentarios (demanda_id, user_id, message, created_at)
             VALUES (:demanda_id, :user_id, :message, NOW())',
            [
                'demanda_id' => $demandaId,
                'user_id' => $userId,
                'message' => $message,
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }
}

