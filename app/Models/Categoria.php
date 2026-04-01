<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/** Model para categorias de demandas. */
final class Categoria
{
    /** Lista categorias ativas. */
    public static function listAll(): array
    {
        return DB::query('SELECT * FROM categorias WHERE is_active = 1 ORDER BY name')->fetchAll();
    }

    /** Lista todas as categorias (admin). */
    public static function listAllAdmin(): array
    {
        return DB::query('SELECT * FROM categorias ORDER BY name')->fetchAll();
    }

    /** Busca categoria por id. */
    public static function findById(int $id): ?array
    {
        $row = DB::query('SELECT * FROM categorias WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
        return $row ?: null;
    }

    /** Cria nova categoria e retorna id. */
    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO categorias (name, is_active) VALUES (:name, :active)',
            ['name' => trim((string)$data['name']), 'active' => (int)($data['is_active'] ?? 1)]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    /** Atualiza categoria. */
    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE categorias SET name = :name, is_active = :active WHERE id = :id',
            ['id' => $id, 'name' => trim((string)$data['name']), 'active' => (int)($data['is_active'] ?? 1)]
        );
    }
}

