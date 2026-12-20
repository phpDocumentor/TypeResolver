<?php

declare(strict_types=1);

/**
 * This file is part of phpDocumentor.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @link      http://phpdoc.org
 */

namespace phpDocumentor\Reflection\PseudoTypes;

use phpDocumentor\Reflection\TypeResolver;
use phpDocumentor\Reflection\Types\String_;
use PHPUnit\Framework\TestCase;

final class StringValueTest extends TestCase
{
    public function testCreate(): void
    {
        $value = 'abcdef';
        $type = new StringValue($value);

        $this->assertSame($value, $type->getValue());
        $this->assertEquals(new String_(), $type->underlyingType());
    }

    public function testEscapedValueRoundTrip(): void
    {
        $value = new StringValue("a\"b\\next\nline");

        $this->assertEquals($value, (new TypeResolver())->resolve((string) $value));
    }

    public function testToString(): void
    {
        $this->assertSame('"abcd"', (string) (new StringValue('abcd')));
    }
}
