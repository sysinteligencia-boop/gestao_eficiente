<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Sla;
use App\Models\Secretaria;
use DateTimeImmutable;

final class SLAEngine
{
    public static function computeDueAt(?int $secretariaId, ?int $categoriaId, ?int $subcategoriaId, DateTimeImmutable $openedAt): ?DateTimeImmutable
    {
        $hours = Sla::resolveHours($secretariaId, $categoriaId, $subcategoriaId);
        if ($hours === null && $secretariaId !== null) {
            $sec = Secretaria::findById($secretariaId);
            if ($sec) {
                $hours = (int)$sec['sla_hours_default'];
            }
        }

        if ($hours === null || $hours <= 0) {
            return null;
        }

        return $openedAt->modify('+' . $hours . ' hours');
    }

    public static function computeSlaStatus(?string $dueAt, ?string $resolvedAt): string
    {
        if ($dueAt === null || $dueAt === '') {
            return 'SEM_SLA';
        }

        if ($resolvedAt !== null && $resolvedAt !== '') {
            return (strtotime($resolvedAt) <= strtotime($dueAt)) ? 'CUMPRIDO' : 'VIOLADO';
        }

        $now = time();
        $due = strtotime($dueAt);
        if ($due === false) {
            return 'SEM_SLA';
        }

        if ($now <= $due) {
            $remaining = $due - $now;
            if ($remaining <= 60 * 60 * 6) {
                return 'EM_RISCO';
            }
            return 'NO_PRAZO';
        }

        return 'ATRASADO';
    }
}

