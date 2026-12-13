<?php
declare(strict_types=1);
spl_autoload_register(static function (string $class): void {
    $prefix = 'Period\\CustomUtility\\';
    if (str_starts_with($class, $prefix)) {
        $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($path)) require $path;
    }
});
use Period\CustomUtility\ArgsResolver;
use Period\CustomUtility\ArrayUtil;
use Period\CustomUtility\ImageUtil;
use Period\CustomUtility\TemplateFormatter;
use Period\CustomUtility\Value;
$checks = [
    'merge maps' => [(new ArgsResolver())->resolve(['a'=>['x'=>1,'y'=>2]], ['a'=>['x'=>3]]), ['a'=>['x'=>3,'y'=>2]]],
    'replace lists' => [(new ArgsResolver())->resolve(['a'=>[1,2]], ['a'=>[3]]), ['a'=>[3]]],
    'present null' => [ArrayUtil::get(['a'=>null],'a','fallback'), null],
    'missing key' => [ArrayUtil::get([],'a','fallback'), 'fallback'],
    'flatten' => [ArrayUtil::flatten([1,[2,[],[3]]]), [1,2,3]],
    'empty list' => [ArrayUtil::isList([]), true],
    'sparse map' => [ArrayUtil::isList([0=>1,2=>2]), false],
    'orientation' => [ImageUtil::orientation(1920,1080), 'landscape'],
    'invalid orientation' => [ImageUtil::orientation(0,1080), 'unknown'],
    'aspect ratio' => [ImageUtil::aspectRatio(1920,1080), '16:9'],
    'template' => [(new TemplateFormatter())->format(' {{ a }} / {{ missing }} ', ['a'=>'OK']), 'OK /'],
    'zero' => [Value::fallback(0, 99), 0],
    'null' => [Value::fallback(null, 99), 99],
];
foreach ($checks as $name => [$actual,$expected]) {
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL: $name\n");
        exit(1);
    }
}
echo 'PASS: ' . count($checks) . " smoke checks\n";
