<?php

declare(strict_types=1);

namespace Period\CustomUtility\Tests;

use PHPUnit\Framework\TestCase;
use Period\CustomUtility\Value;

final class ValueTest extends TestCase
{
    public function testFallbackReturnsFallbackForEmptyValue(): void
    {
        $this->assertSame('fallback', Value::fallback('', 'fallback'));
    }

    public function testFallbackPreservesZeroWhenConsiderZeroTrue(): void
    {
        $this->assertSame(0, Value::fallback(0, 'fallback', true));
    }

    public function testFallbackUsesFallbackForZeroWhenConsiderZeroFalse(): void
    {
        $this->assertSame('fallback', Value::fallback(0, 'fallback', false));
    }
}
