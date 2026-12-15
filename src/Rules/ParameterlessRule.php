<?php

declare(strict_types=1);

namespace Solo\Validator\Rules;

use Solo\Validator\InvalidRuleException;
use Solo\Validator\ParameterizedRule;
use Solo\Validator\RuleInterface;

/**
 * @internal
 */
abstract class ParameterlessRule implements RuleInterface, ParameterizedRule
{
    final public function checkParams(array $params): void
    {
        if ($params !== []) {
            throw InvalidRuleException::invalidParams('no parameters');
        }
    }
}
