<?php declare(strict_types=1);

use Composer\InstalledVersions;
use PhpParser\Node\Expr\MethodCall;
use PHPUnit\Framework\TestCase;

final class TypeCheckTest extends TestCase
{
    public function testPestRectorTypes(): void
    {
        foreach (['phpstan/phpstan', 'rector/rector', 'phpunit/phpunit', 'pestphp/pest-plugin-phpstan', 'nikic/php-parser'] as $package) {
            fwrite(STDERR, "$package " . InstalledVersions::getPrettyVersion($package) . ' ' . InstalledVersions::getReference($package) . "\n");
        }

        $root = getcwd() . '/vendor/nikic/php-parser/lib/PhpParser/Node/Expr';
        $method = new ReflectionClass(MethodCall::class);
        fwrite(STDERR, "PHPUnit loaded " . $method->getFileName() . ' ' . $method->getProperty('args')->getDocComment() . "\n");
        self::assertSame("$root/MethodCall.php", $method->getFileName());
        foreach (['phpstan.neon', 'vendor/phpstan/phpstan/phpstan.phar', 'vendor/rector/rector/vendor/nikic/php-parser/lib/PhpParser/Node/Expr/MethodCall.php', 'src/AbstractRector.php', 'src/Rules/EnsureTypeChecksFirstRector.php', 'src/Rules/Pest2ToPest3/UsesToExtendRector.php', 'src/Rules/RemoveRedundantPestUsesRector.php'] as $file) {
            fwrite(STDERR, $file . ' ' . hash_file('sha256', $file) . "\n");
        }

        $dir = sys_get_temp_dir() . '/types-' . bin2hex(random_bytes(8));
        self::assertTrue(mkdir($dir));
        file_put_contents("$dir/observe.ini", 'auto_prepend_file=' . __DIR__ . "/observe.php\n");
        $env = ['TMPDIR' => $dir, 'PHP_INI_SCAN_DIR' => ":$dir", 'COLUMNS' => '520'] + getenv();
        fwrite(STDERR, "composer --no-plugins test:types (phpstan analyse --ansi)\n");
        $process = proc_open(['composer', '--no-plugins', 'test:types'], [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, null, $env);
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $code = proc_close($process);
        $output = preg_replace('/\x1b\[[0-9;]*[mGK]/', '', $output);
        $output = preg_replace('/[ \t]+$/m', '', $output);
        fwrite(STDERR, $output);
        foreach (['MethodCall', 'FuncCall'] as $node) {
            $file = "$root/$node.php";
            self::assertStringContainsString("PHPStan analysed symbol $file " . hash_file('sha256', $file), $output);
        }
        self::assertStringContainsString('100%', $output);
        self::assertSame(0, $code, implode("\n", preg_grep('/^ *264 +Method |Found \d+ errors/', explode("\n", $output))));
    }
}
