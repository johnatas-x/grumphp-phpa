<?php

declare(strict_types=1);

function is_filled(?string $value): bool
{
    if ($value) {
        return true;
    }

    return false;
}
