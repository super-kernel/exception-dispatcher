<?php

declare(strict_types=1);

namespace SuperKernel\ExceptionDispatcher\Exception;

use InvalidArgumentException;

/**
 * Raised when the dispatcher or the handler registry is created and a handler declaration is invalid; the message
 * names the class and the rule.
 */
final class InvalidExceptionHandlerDeclarationException extends InvalidArgumentException implements
    ExceptionDispatcherExceptionInterface
{
}
