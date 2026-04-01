<?php
declare(strict_types=1);

namespace App\Core;

final class Workflow
{
    public const STATUS_ABERTA = 'ABERTA';
    public const STATUS_RECEBIDA_SECRETARIA = 'RECEBIDA_SECRETARIA';
    public const STATUS_EM_ANALISE = 'EM_ANALISE';
    public const STATUS_ENCAMINHADA = 'ENCAMINHADA';
    public const STATUS_EM_EXECUCAO = 'EM_EXECUCAO';
    public const STATUS_AGUARDANDO_MATERIAL = 'AGUARDANDO_MATERIAL';
    public const STATUS_PARCIALMENTE_RESOLVIDA = 'PARCIALMENTE_RESOLVIDA';
    public const STATUS_RESOLVIDA = 'RESOLVIDA';
    public const STATUS_CANCELADA = 'CANCELADA';

    public static function statuses(): array
    {
        return [
            self::STATUS_ABERTA => 'Aberta',
            self::STATUS_RECEBIDA_SECRETARIA => 'Recebida pela Secretaria',
            self::STATUS_EM_ANALISE => 'Em análise',
            self::STATUS_ENCAMINHADA => 'Encaminhada',
            self::STATUS_EM_EXECUCAO => 'Em execução',
            self::STATUS_AGUARDANDO_MATERIAL => 'Aguardando material',
            self::STATUS_PARCIALMENTE_RESOLVIDA => 'Parcialmente resolvida',
            self::STATUS_RESOLVIDA => 'Resolvida',
            self::STATUS_CANCELADA => 'Cancelada',
        ];
    }

    public static function canOverrideFlow(): bool
    {
        $key = Auth::roleKey();
        return in_array($key, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true);
    }
}

