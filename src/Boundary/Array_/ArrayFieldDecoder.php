<?php

declare(strict_types=1);

namespace Raoh\Boundary\Array_;

use Raoh\Decoder;
use Raoh\ErrorCodes;
use Raoh\FieldDecoder;
use Raoh\DecoderTrait;
use Raoh\Path;
use Raoh\Result;

/**
 * @internal
 *
 * @template I
 * @template T
 * @implements FieldDecoder<I,T>
 */
final class ArrayFieldDecoder implements FieldDecoder
{
    /** @use DecoderTrait<I, T> */
    use DecoderTrait;

    /**
     * @param Decoder<I, T> $dec
     */
    public function __construct(
        private readonly string $name,
        private readonly Decoder $dec,
    ) {
    }

    public function fieldName(): string
    {
        return $this->name;
    }

    public function decode(mixed $in, ?Path $path = null): Result
    {
        $p = $path ?? Path::root();
        $fieldPath = $p->append($this->name);
        if (!is_array($in) || !array_key_exists($this->name, $in)) {
            return Result::fail($fieldPath, ErrorCodes::Required->value, 'is required');
        }
        return $this->dec->decode($in[$this->name], $fieldPath);
    }
}
