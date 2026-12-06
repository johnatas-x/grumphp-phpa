<?php

declare(strict_types=1);

function is_set(?string $value): bool
{
    if (is_string($value)) {
        return true;
    }

    return false;
}
