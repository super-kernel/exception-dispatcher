<?php

declare(strict_types=1);

namespace SuperKernel\ExceptionDispatcher\Contract;

use Throwable;

/**
 * Handles an exception that a handler declared with #[ExceptionHandler] accepts.
 */
interface ExceptionHandlerInterface
{
    /**
     * Returning completes the handling. An exception raised here is recorded through the standard output logger with
     * the original one, the other matching handlers still run, and the original is recorded when no handler completes.
     */
    public function handle(Throwable $throwable): void;
}
