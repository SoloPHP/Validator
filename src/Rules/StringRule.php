<?php

declare(strict_types=1);

namespace Solo\Validator\Rules;

use Solo\Validator\Field;

final class StringRule extends ParameterlessRule
{
    public function validate(mixed $value, array $params, Field $field): ?array
    {
        return is_string($value) ? null : ['rule' => 'string'];
    }
}
