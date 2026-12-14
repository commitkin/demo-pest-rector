<?php declare(strict_types=1);

use PhpParser\Node\Expr\MethodCall;
use PHPStan\Reflection\ReflectionProviderStaticAccessor;
use PHPStan\Type\VerbosityLevel;

register_shutdown_function(static function (): void {
    if (!defined('__PHPSTAN_RUNNING__') || !in_array('analyse', $_SERVER['argv'], true)) {
        return;
    }

    if (class_exists(MethodCall::class, false)) {
        fwrite(STDERR, 'PHPStan runtime parser ' . (new ReflectionClass(MethodCall::class))->getFileName() . "\n");
    }
    $provider = ReflectionProviderStaticAccessor::getInstance();
    foreach ([MethodCall::class, PhpParser\Node\Expr\FuncCall::class] as $class) {
        $node = $provider->getClass($class);
        $file = realpath($node->getFileName());
        $args = $node->getNativeProperty('args')->getReadableType()->describe(VerbosityLevel::precise());
        fwrite(STDERR, "PHPStan analysed symbol $file " . hash_file('sha256', $file) . " args=$args\n");
    }
});
