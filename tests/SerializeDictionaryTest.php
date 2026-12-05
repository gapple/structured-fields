<?php

namespace gapple\Tests\StructuredFields;

use gapple\StructuredFields\SerializeException;
use gapple\StructuredFields\Serializer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Serializer::class)]
class SerializeDictionaryTest extends TestCase
{
    public function testUntyped(): void
    {
        $dictionary = (object) [
            'one' => [true, (object) []],
            'two' => ['three', (object) ['param' => 'value']],
        ];

        $this->assertEquals(
            'one, two="three";param="value"',
            Serializer::serializeDictionary($dictionary)
        );
    }

    public function testKeyWithTrailingNewline(): void
    {
        $this->expectException(SerializeException::class);
        $this->expectExceptionMessage('Invalid characters in key');

        Serializer::serializeDictionary((object) ["key\n" => [true, (object) []]]);
    }
}
