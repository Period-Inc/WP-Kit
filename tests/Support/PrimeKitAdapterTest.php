<?php

declare(strict_types=1);

namespace Period\WpKit\Tests\Support;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PrimeKitAdapterTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function classNames(): array
    {
        return [
            'ArgsResolver' => ['ArgsResolver'],
            'ArrayUtil' => ['ArrayUtil'],
            'ImageUtil' => ['ImageUtil'],
            'TemplateFormatter' => ['TemplateFormatter'],
            'Value' => ['Value'],
        ];
    }

    #[DataProvider('classNames')]
    public function testLegacyNameIsAliasOfPrimeKitClass(string $name): void
    {
        $legacy = 'Period\\WpKit\\Support\\' . $name;

        self::assertTrue(class_exists($legacy));
        self::assertSame('Period\\PrimeKit\\' . $name, (new \ReflectionClass($legacy))->getName());
    }

    #[DataProvider('classNames')]
    public function testLegacyFileCanBeRequiredDirectly(string $name): void
    {
        require_once dirname(__DIR__, 2) . '/src/Support/' . $name . '.php';

        self::assertTrue(class_exists('Period\\WpKit\\Support\\' . $name, false));
    }

    public function testInstancesSatisfyBothNames(): void
    {
        $resolver = new \Period\WpKit\Support\ArgsResolver();

        self::assertInstanceOf(\Period\PrimeKit\ArgsResolver::class, $resolver);
        self::assertInstanceOf(\Period\WpKit\Support\ArgsResolver::class, $resolver);
    }

    public function testWordPressTemplateFormatterStillExtendsLegacyBase(): void
    {
        self::assertTrue(is_subclass_of(
            \Period\WpKit\WordPress\TemplateFormatter::class,
            \Period\WpKit\Support\TemplateFormatter::class
        ));
    }

    public function testStaticCallThroughLegacyName(): void
    {
        self::assertSame('16:9', \Period\WpKit\Support\ImageUtil::aspectRatio(1920, 1080));
    }
}
