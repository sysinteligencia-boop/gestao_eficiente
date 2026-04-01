<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base para modelos do domínio.
 *
 * Centraliza utilitários comuns aos models, por exemplo acesso ao DB.
 */
abstract class Model
{
    /**
     * Fabrica uma instância de `DB` para uso em consultas.
     *
     * @return DB
     */
    protected static function db(): DB
    {
        return new DB();
    }
}

