<?php

declare(strict_types=1);

// Keeps the legacy Period\WpKit\Support names as aliases of period/prime-kit classes.
// Registered in composer "autoload.files" so the names also exist under --classmap-authoritative.
(static function (): void {
    foreach (['ArgsResolver', 'ArrayUtil', 'ImageUtil', 'TemplateFormatter', 'Value'] as $name) {
        $legacy = 'Period\\WpKit\\Support\\' . $name;
        if (!class_exists($legacy, false)) {
            class_alias('Period\\PrimeKit\\' . $name, $legacy);
        }
    }
})();
