<?php

declare(strict_types=1);

namespace Raoh;

/**
 * Adapts a plain closure to the Decoder interface.
 *
 * @template I
 * @template T
 * @implements Decoder<I, T>
 */
final class CallableDecoder implements Decoder
{
    /** @use DecoderTrait<I, T> */
    use DecoderTrait;

    /**
     * @param \Closure(I, Path): Result<T> $fn
     */
    private function __construct(
        /** @var \Closure(I, Path): Result<T> */
        private readonly \Closure $fn
    )
    {
    }

    /**
     * @param callable(I, Path): T $fn
     * @return self<I, T>
     */
    public static function of(callable $fn): self
    {
        return new self(\Closure::fromCallable($fn));
    }

    public function decode(mixed $in, ?Path $path = null): Result
    {
        return ($this->fn)($in, $path ?? Path::root());
    }
}
