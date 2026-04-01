<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Subcategoria de demanda — usada para categorizar solicitações.
 * Contém métodos utilitários para listagem e relacionamento com `Categoria`.
 */
final class Subcategoria
{
    public static function listAllAdmin(): array
    {
        return DB::query(
            'SELECT s.*, c.name AS categoria_name
             FROM subcategorias s
             JOIN categorias c ON c.id = s.categoria_id
             ORDER BY c.name, s.name'
        )->fetchAll();
    }

    public static function listByCategoria(int $categoriaId): array
    {
        return DB::query(
            'SELECT * FROM subcategorias WHERE categoria_id = :id AND is_active = 1 ORDER BY name',
            ['id' => $categoriaId]
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $row = DB::query('SELECT * FROM subcategorias WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO subcategorias (categoria_id, name, is_active) VALUES (:categoria_id, :name, :active)',
            [
                'categoria_id' => (int)$data['categoria_id'],
                'name' => trim((string)$data['name']),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE subcategorias SET categoria_id = :categoria_id, name = :name, is_active = :active WHERE id = :id',
            [
                'id' => $id,
                'categoria_id' => (int)$data['categoria_id'],
                'name' => trim((string)$data['name']),
                'active' => (int)($data['is_active'] ?? 1),
            ]
        );
    }
}

