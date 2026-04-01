<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Representa papeis/níveis de usuários (ex.: admin, operador).
 * Fornece utilitários para comparar níveis e persistir associações.
 */
final class Role
{
    public static function listAll(): array
    {
        return DB::query('SELECT id, `key`, `name`, `level` FROM roles ORDER BY `level` DESC')->fetchAll();
    }
}

