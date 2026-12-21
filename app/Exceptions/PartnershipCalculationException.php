<?php

namespace App\Exceptions;

use InvalidArgumentException;

/**
 * Input atau pengaturan tidak valid untuk PartnershipCalculator. `reason`
 * adalah kode tetap yang sama dengan versi JavaScript (properti `reason`).
 */
class PartnershipCalculationException extends InvalidArgumentException
{
    public const KELAS_TIDAK_DIKENAL = 'kelas_tidak_dikenal';

    public const SETORAN_TIDAK_VALID = 'setoran_tidak_valid';

    public const DRIVER_TIDAK_VALID = 'driver_tidak_valid';

    public const PENGATURAN_TIDAK_VALID = 'pengaturan_tidak_valid';

    public function __construct(public readonly string $reason, string $message)
    {
        parent::__construct($message);
    }
}
