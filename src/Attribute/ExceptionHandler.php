<?php

declare(strict_types=1);

namespace SuperKernel\ExceptionDispatcher\Attribute;

use Attribute;
use Throwable;

/**
 * Marks a class as a handler of the exceptions of one type, with a priority.
 *
 * Handlers of the matching type run from the highest priority down, in discovery order for equal priorities. A
 * protocol package derives this class for its own handler family; the subclass must declare its own native
 * `#[Attribute(Attribute::TARGET_CLASS)]`, and a class may carry only one Attribute of the family.
 */
#[Attribute(Attribute::TARGET_CLASS)]
readonly class ExceptionHandler
{
    /**
     * @param class-string<Throwable> $exception
     */
    public function __construct(public string $exception = Throwable::class, public int $priority = 0)
    {
    }
}
