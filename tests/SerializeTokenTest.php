<?php

namespace gapple\Tests\StructuredFields;

use gapple\StructuredFields\SerializeException;
use gapple\StructuredFields\Serializer;
use gapple\StructuredFields\Token;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Serializer::class)]
#[CoversClass(Token::class)]
class SerializeTokenTest extends TestCase
{
    public function testTokenWithTrailingNewline(): void
    {
        $this->expectException(SerializeException::class);
        $this->expectExceptionMessage('Invalid characters in token');

        Serializer::serializeItem(new Token("abc\n"));
    }

    public function testParameterKeyWithTrailingNewline(): void
    {
        $this->expectException(SerializeException::class);
        $this->expectExceptionMessage('Invalid characters in key');

        Serializer::serializeItem(1, (object) ["key\n" => true]);
    }
}
