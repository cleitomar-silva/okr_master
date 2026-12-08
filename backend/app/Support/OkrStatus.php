<?php

namespace App\Support;

final class OkrStatus
{
    public const PLANEJADO = 'planejado';

    public const EM_ANDAMENTO = 'em_andamento';

    public const IMPEDIDO = 'impedido';

    public const CANCELADO = 'cancelado';

    public const CONCLUIDO = 'concluido';

    public const ALL = [
        self::PLANEJADO,
        self::EM_ANDAMENTO,
        self::IMPEDIDO,
        self::CANCELADO,
        self::CONCLUIDO,
    ];

    public const DEFAULT = self::PLANEJADO;
}
