<?php
declare(strict_types=1);

namespace Paysera\Component\Normalization\Tests;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class SourceCompilationTest extends TestCase
{
    public function testSourceFilesCompileWithoutDeprecations(): void
    {
        $sourceFilePaths = $this->findSourceFilePaths();
        $this->assertNotEmpty($sourceFilePaths);

        $deprecations = [];
        foreach ($sourceFilePaths as $sourceFilePath) {
            $deprecations = array_merge($deprecations, preg_grep('/^Deprecated: /', $this->lint($sourceFilePath)));
        }

        $this->assertSame([], $deprecations);
    }

    private function findSourceFilePaths(): array
    {
        $sourceFiles = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(dirname(__DIR__) . '/src', FilesystemIterator::SKIP_DOTS)
        );

        $paths = [];
        foreach ($sourceFiles as $sourceFile) {
            if ($sourceFile->getExtension() === 'php') {
                $paths[] = $sourceFile->getPathname();
            }
        }

        return $paths;
    }

    private function lint(string $path): array
    {
        exec(
            sprintf(
                '%s -n -d error_reporting=-1 -d display_errors=1 -d log_errors=0 -l %s 2>&1',
                escapeshellarg(PHP_BINARY),
                escapeshellarg($path)
            ),
            $output,
            $exitCode
        );
        $this->assertSame(0, $exitCode, implode(PHP_EOL, $output));

        return $output;
    }
}
