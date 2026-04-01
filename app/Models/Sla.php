<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Regras e parâmetros de SLA (Service Level Agreement) aplicáveis às demandas.
 * Fornece cálculo de prazos, prioridades e mapeamentos para interface administrativa.
 */
final class Sla
{
    public static function listAllAdmin(): array
    {
        return DB::query(
            'SELECT s.id, s.secretaria_id, sec.name AS secretaria_name, s.categoria_id, c.name AS categoria_name,
                    s.subcategoria_id, sc.name AS subcategoria_name, s.hours
             FROM sla s
             LEFT JOIN secretarias sec ON sec.id = s.secretaria_id
             LEFT JOIN categorias c ON c.id = s.categoria_id
             LEFT JOIN subcategorias sc ON sc.id = s.subcategoria_id
             ORDER BY sec.name, c.name, sc.name'
        )->fetchAll();
    }

    public static function resolveHours(?int $secretariaId, ?int $categoriaId, ?int $subcategoriaId): ?int
    {
        if ($secretariaId === null && $categoriaId === null && $subcategoriaId === null) {
            return null;
        }

        $row = DB::query(
            'SELECT hours
             FROM sla
             WHERE (secretaria_id <=> :secretaria_id)
               AND (categoria_id <=> :categoria_id)
               AND (subcategoria_id <=> :subcategoria_id)
             LIMIT 1',
            [
                'secretaria_id' => $secretariaId,
                'categoria_id' => $categoriaId,
                'subcategoria_id' => $subcategoriaId,
            ]
        )->fetch();

        if ($row && isset($row['hours'])) {
            return (int)$row['hours'];
        }

        $row = DB::query(
            'SELECT hours
             FROM sla
             WHERE (secretaria_id <=> :secretaria_id)
               AND (subcategoria_id <=> :subcategoria_id)
             LIMIT 1',
            [
                'secretaria_id' => $secretariaId,
                'subcategoria_id' => $subcategoriaId,
            ]
        )->fetch();

        if ($row && isset($row['hours'])) {
            return (int)$row['hours'];
        }

        $row = DB::query(
            'SELECT hours
             FROM sla
             WHERE (secretaria_id <=> :secretaria_id)
               AND (categoria_id <=> :categoria_id)
             LIMIT 1',
            [
                'secretaria_id' => $secretariaId,
                'categoria_id' => $categoriaId,
            ]
        )->fetch();

        if ($row && isset($row['hours'])) {
            return (int)$row['hours'];
        }

        $row = DB::query(
            'SELECT hours
             FROM sla
             WHERE secretaria_id <=> :secretaria_id
               AND categoria_id IS NULL
               AND subcategoria_id IS NULL
             LIMIT 1',
            [
                'secretaria_id' => $secretariaId,
            ]
        )->fetch();

        if ($row && isset($row['hours'])) {
            return (int)$row['hours'];
        }

        return null;
    }

    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO sla (secretaria_id, categoria_id, subcategoria_id, hours)
             VALUES (:secretaria_id, :categoria_id, :subcategoria_id, :hours)',
            [
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'categoria_id' => $data['categoria_id'] !== '' ? (int)$data['categoria_id'] : null,
                'subcategoria_id' => $data['subcategoria_id'] !== '' ? (int)$data['subcategoria_id'] : null,
                'hours' => (int)$data['hours'],
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        DB::query('DELETE FROM sla WHERE id = :id', ['id' => $id]);
    }
}

