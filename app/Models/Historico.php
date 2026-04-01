<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Histórico de eventos das demandas — grava ações como criação, despacho,
 * alteração de status e comentários do operador.
 */
final class Historico
{
    public static function listByDemanda(int $demandaId): array
    {
        return DB::query(
            'SELECT h.id, h.demanda_id, h.user_id, u.name AS user_name, h.action, h.meta_json, h.created_at
             FROM historico h
             LEFT JOIN users u ON u.id = h.user_id
             WHERE h.demanda_id = :id
             ORDER BY h.created_at ASC',
            ['id' => $demandaId]
        )->fetchAll();
    }

    public static function add(int $demandaId, ?int $userId, string $action, array $meta = []): int
    {
        DB::query(
            'INSERT INTO historico (demanda_id, user_id, action, meta_json, created_at)
             VALUES (:demanda_id, :user_id, :action, :meta_json, NOW())',
            [
                'demanda_id' => $demandaId,
                'user_id' => $userId,
                'action' => $action,
                'meta_json' => json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }
}

